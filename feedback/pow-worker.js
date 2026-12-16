// pow-worker.js — solves an ALTCHA proof-of-work challenge off the main thread.
// Input: { challenge, salt, maxnumber }. Output: { number } with SHA-256(salt + number) === challenge,
// or { number: null } if there is none.

'use strict';

// Hashes are computed this many at a time: crypto.subtle is asynchronous, so batching keeps it busy.
const BATCH = 500;

const hexToBytes = (hex) => Uint8Array.from(hex.match(/../g) ?? [], (byte) => parseInt(byte, 16));

const equals = (buffer, target) => {
  const bytes = new Uint8Array(buffer);
  return target.every((byte, i) => bytes[i] === byte);
};

self.onmessage = async ({ data: { challenge, salt, maxnumber } }) => {
  const target = hexToBytes(challenge);
  const encoder = new TextEncoder();
  for (let start = 0; start <= maxnumber; start += BATCH) {
    const end = Math.min(start + BATCH - 1, maxnumber);
    const hashes = [];
    for (let n = start; n <= end; n++) {
      hashes.push(crypto.subtle.digest('SHA-256', encoder.encode(salt + n)));
    }
    const index = (await Promise.all(hashes)).findIndex((hash) => equals(hash, target));
    if (index !== -1) {
      self.postMessage({ number: start + index });
      return;
    }
  }
  self.postMessage({ number: null });
};
