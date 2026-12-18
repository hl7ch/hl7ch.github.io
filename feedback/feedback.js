// feedback.js — the fhir.ch feedback form (/feedback/?ig=<package-id>[#version]&page=<page>).
//
// The IG must be one of those /js/load-data.js lists for the fhir.ch home page (loaded before this
// module; it sets window.FHIR_CH_IGS_READY). Feedback goes to the GitHub repository of the IG's
// "source" link there; an IG without a GitHub source link cannot take feedback. The
// feedback-backend service runs the same load-data.js to decide where the issue goes.
//
// Opening the issue on GitHub, prefilled with part 01, is the preferred route. People without a
// GitHub account fill in part 02 and send the form to the backend named in
// <meta name="feedback-backend">, together with the solution of an ALTCHA proof-of-work challenge,
// solved in pow-worker.js. The challenge is only fetched once part 02 is touched.
//
// Loaded as a module (<script type="module">): strict mode, deferred, and its own scope.

const RELATIVE_PAGE = /^[A-Za-z0-9._~-]+(?:\/[A-Za-z0-9._~-]+)*\/?(?:#[A-Za-z0-9._~-]*)?$/;
const FHIR_CH_URL = /^https:\/\/(www\.)?fhir\.ch\/[^\s<>()]*$/;
const VERSION = /^[0-9A-Za-z][0-9A-Za-z.+-]{0,39}$/;
const GITHUB_SOURCE = /^https:\/\/github\.com\/([A-Za-z0-9-]+\/[A-Za-z0-9._-]+?)(?:\.git)?\/?$/;
const GITHUB_URL_MAX = 7000;

const RULES = {
  title:        { required: true,  min: 3,  max: 200 },
  description:  { required: true,  min: 10, max: 20000 },
  name:         { required: true,  min: 2,  max: 200 },
  organization: { required: false, min: 0,  max: 200 },
  page:         { required: false, min: 0,  max: 500 },
};

const HTML_ESCAPES = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

const params = new URLSearchParams(location.search);
let guide = null;   // { id, title, canonical, repository }
let version = '';
let powPromise = null;   // the current challenge, solved or being solved; null until part 02 is touched

const $ = (id) => document.getElementById(id);
const show = (el, visible) => { el.hidden = !visible; };
const fieldValue = (name) => $(`fb-${name}`).value.trim();

// ─────────────────────────── Configuration ───────────────────────────

function backendUrl() {
  let url = document.querySelector('meta[name="feedback-backend"]')?.content ?? '';
  // Local testing only: ?backend=… is ignored anywhere but localhost.
  if (/^(localhost|127\.0\.0\.1|\[::1\])$/.test(location.hostname) && params.get('backend')) {
    url = params.get('backend');
  }
  return url.replace(/\/+$/, '');
}

// ───────────────────────────── IG lookup ─────────────────────────────

/** "ch.fhir.ig.ch-core#6.0.0", "ch.fhir.ig.ch-core|6.0.0", "ch.fhir.ig.ch-core" or "ch-core". */
function parseIg(ig, explicitVersion) {
  const [rawId = '', suffix = ''] = (ig ?? '').trim().split(/[#|]/);
  const packageId = rawId && !rawId.includes('.') ? `ch.fhir.ig.${rawId}` : rawId;
  const v = (explicitVersion || suffix).trim();
  return { packageId, version: VERSION.test(v) ? v : '' };
}

/** Finds the IG in the list load-data.js builds (it has one entry per published and ballot version). */
async function loadGuide(packageId) {
  if (!window.FHIR_CH_IGS_READY) throw new Error('/js/load-data.js is not loaded');
  const entries = (await window.FHIR_CH_IGS_READY).filter((ig) => ig.identifier === packageId);
  if (!entries.length) return null;

  const repository = entries
    .map((ig) => GITHUB_SOURCE.exec(ig.links?.source ?? '')?.[1])
    .find(Boolean) ?? null;
  const history = entries.map((ig) => ig.links?.history).find(Boolean) ?? '';
  return {
    id: packageId,
    title: entries[0].name || packageId,
    canonical: history.replace(/\/history\.html$/, ''),
    repository,
  };
}

function guideBaseUrl() {
  const base = guide.canonical.replace(/^http:\/\//, 'https://').replace(/\/+$/, '');
  return version ? `${base}/${version}` : base;
}

/** The IG template sends page.url, which starts with "/" ("/" alone for the home page): drop it. */
const normalizePage = (page) => (page ?? '').trim().replace(/^\/+/, '');

/** Link to the page on fhir.ch, or null when the value is not a plain relative path or fhir.ch URL. */
function pageUrl(value) {
  if (FHIR_CH_URL.test(value)) return value;
  const page = normalizePage(value);
  if (!page) return null;
  if (!RELATIVE_PAGE.test(page) || page.split('/').includes('..') || !guide.canonical) return null;
  return `${guideBaseUrl()}/${page}`;
}

// ───────────────────────── GitHub prefilled link ─────────────────────────

function githubIssueUrl() {
  const base = `https://github.com/${guide.repository}/issues/new`;
  const title = fieldValue('title');
  const page = fieldValue('page');
  const url = pageUrl(page);
  let description = fieldValue('description');

  const context = ['', '---', '',
    `- **Implementation guide:** ${guide.title} · \`${guide.id}\`${version ? ` · version ${version}` : ''}`];
  if (page) context.push(`- **Page:** ${url ? `[${page}](${url})` : page}`);

  const build = (text) => {
    const query = new URLSearchParams();
    if (title) query.set('title', title);
    query.set('body', (text ? `${text}\n` : '') + context.join('\n'));
    return `${base}?${query}`;
  };

  let link = build(description);
  // Browsers and GitHub refuse very long URLs: shorten the description until it fits.
  while (link.length > GITHUB_URL_MAX && description.length > 0) {
    description = description.slice(0, Math.max(0, description.length - Math.max(200, link.length - GITHUB_URL_MAX)));
    link = build(`${description}\n\n*(shortened, please paste the rest)*`);
  }
  return link;
}

function refreshLinks() {
  if (!guide) return;
  $('fb-github-link').href = githubIssueUrl();
  const url = pageUrl(fieldValue('page'));
  const link = $('fb-page-link');
  show(link, Boolean(url));
  if (url) link.href = url;
}

// ──────────────────────────── Anti-spam ────────────────────────────

function setPow(text, state) {
  const el = $('fb-pow');
  el.textContent = text;
  el.className = state ? `fb-pow ${state}` : 'fb-pow';
}

function solve(challenge) {
  return new Promise((resolve, reject) => {
    const worker = new Worker('/feedback/pow-worker.js');
    worker.onmessage = (e) => { worker.terminate(); resolve(e.data.number); };
    worker.onerror = () => { worker.terminate(); reject(new Error('The anti-spam worker failed.')); };
    worker.postMessage(challenge);
  });
}

/** Fetches and solves a new challenge; resolves to `{ expires, payload }`. */
function startPow() {
  setPow('● Running the anti-spam check…');
  powPromise = (async () => {
    const res = await fetch(`${backendUrl()}/challenge`, { headers: { accept: 'application/json' } });
    if (!res.ok) throw new Error(`challenge ${res.status}`);
    const challenge = await res.json();
    const number = await solve(challenge);
    if (number == null) throw new Error('No solution found.');
    setPow('✓ Anti-spam check passed', 'ok');

    const { algorithm, salt, signature } = challenge;
    const expires = Number(new URLSearchParams(salt.split('?')[1] ?? '').get('expires')) * 1000;
    return {
      expires: expires || Infinity,
      payload: btoa(JSON.stringify({ algorithm, challenge: challenge.challenge, number, salt, signature })),
    };
  })();
  powPromise.catch(() => setPow('Anti-spam check not ready — it is retried when you send.', 'fail'));
  return powPromise;
}

/** Starts the anti-spam check the first time part 02 is used. */
function startPowOnce() {
  if (!powPromise) startPow();
}

/** A solved, unexpired payload, solving a new challenge if needed. */
async function powPayload() {
  let solved;
  try {
    solved = await (powPromise ?? startPow());
  } catch {
    solved = await startPow();
  }
  if (solved.expires - Date.now() < 30_000) solved = await startPow();
  return solved.payload;
}

// ──────────────────────────── Validation ────────────────────────────

function setFieldError(name, message = '') {
  const input = $(`fb-${name}`);
  const error = $(`fb-${name}-error`);
  if (!input || !error) return;
  error.textContent = message;
  input.closest('.fb-field').classList.toggle('invalid', Boolean(message));
  input.setAttribute('aria-invalid', message ? 'true' : 'false');
}

function validate() {
  let first = null;
  for (const [name, rule] of Object.entries(RULES)) {
    const value = fieldValue(name);
    const length = [...value].length;
    let message = '';
    if (rule.required && !length) message = 'This field is required.';
    else if (length && length < rule.min) message = `Please enter at least ${rule.min} characters.`;
    else if (length > rule.max) message = `Please enter at most ${rule.max} characters.`;
    setFieldError(name, message);
    if (message && !first) first = $(`fb-${name}`);
  }
  first?.focus();
  return !first;
}

function showAlert(html) {
  const alert = $('fb-alert');
  alert.innerHTML = html;
  show(alert, Boolean(html));
}

const escapeHtml = (text) => String(text).replace(/[&<>"']/g, (c) => HTML_ESCAPES[c]);

const githubFallbackLink = (text) =>
  `<a href="${escapeHtml(githubIssueUrl())}" target="_blank" rel="noopener">${text}</a>`;

// ──────────────────────────── Submission ────────────────────────────

async function send(altcha) {
  const body = {
    ig: guide.id,
    version,
    page: fieldValue('page'),
    title: fieldValue('title'),
    description: fieldValue('description'),
    name: fieldValue('name'),
    organization: fieldValue('organization'),
    website: $('fb-website').value,
    altcha,
  };
  const res = await fetch(`${backendUrl()}/feedback`, {
    method: 'POST',
    headers: { 'content-type': 'application/json', accept: 'application/json' },
    body: JSON.stringify(body),
  });
  const json = await res.json().catch(() => ({}));
  return { status: res.status, body: json };
}

async function onSubmit(event) {
  event.preventDefault();
  showAlert('');
  if (!validate()) return;

  const button = $('fb-submit');
  button.disabled = true;
  button.textContent = 'Sending…';

  try {
    let result = await send(await powPayload());
    // The challenge expired or was already used: solve a new one and try once more.
    if (result.status === 403 && result.body.reason === 'captcha') {
      result = await send((await startPow()).payload);
    }

    if (result.status === 201) {
      done(result.body);
      return;
    }
    for (const [name, message] of Object.entries(result.body.fields ?? {})) setFieldError(name, message);
    const error = escapeHtml(result.body.error || `The feedback could not be sent (error ${result.status}).`);
    const github = result.status >= 500 || result.status === 429
      ? ` You can also ${githubFallbackLink('open the issue on GitHub')} yourself.`
      : '';
    showAlert(error + github);
    if (result.status === 403) startPow();
  } catch {
    showAlert(`The feedback service could not be reached. Please try again later, or ${githubFallbackLink('open the issue on GitHub')}.`);
    startPow();
  } finally {
    button.disabled = false;
    button.textContent = 'Send feedback →';
  }
}

function done({ issue, repository }) {
  const text = $('fb-done-text');
  const issueLink = $('fb-done-issue');
  if (issue) {
    text.innerHTML = `Your feedback was filed as <a href="${escapeHtml(issue.url)}" target="_blank" rel="noopener">issue #${escapeHtml(issue.number)}</a>`
      + ` in <strong>${escapeHtml(repository)}</strong>. You can follow the discussion there.`;
    issueLink.href = issue.url;
    show(issueLink, true);
  } else {
    text.textContent = 'Your feedback was received. (Test mode: no issue was opened.)';
    show(issueLink, false);
  }
  $('fb-done-back').href = pageUrl(fieldValue('page')) || `${guideBaseUrl()}/`;
  show($('fb-form'), false);
  show($('fb-done'), true);
  $('fb-done').scrollIntoView({ behavior: 'smooth', block: 'start' });
  // The solution is used up; the next submission solves a new challenge.
  powPromise = null;
  setPow('');
}

function again() {
  $('fb-title').value = '';
  $('fb-description').value = '';
  refreshLinks();
  show($('fb-done'), false);
  show($('fb-form'), true);
  $('fb-title').focus();
}

// ───────────────────────────── Start-up ─────────────────────────────

function unknown(line, hint) {
  show($('fb-loading'), false);
  if (line) $('fb-unknown-line').textContent = line;
  if (hint) $('fb-unknown-hint').innerHTML = hint;
  $('hero-title').textContent = 'Feedback unavailable.';
  show($('fb-unknown'), true);
}

async function init() {
  const parsed = parseIg(params.get('ig'), params.get('version'));
  version = parsed.version;
  if (!parsed.packageId) {
    unknown();
    return;
  }

  let found;
  try {
    found = await loadGuide(parsed.packageId);
  } catch {
    unknown('The list of implementation guides could not be loaded.', 'Please reload the page in a moment.');
    return;
  }
  if (!found) {
    unknown(`“${parsed.packageId}” is not an implementation guide published on fhir.ch.`);
    return;
  }

  guide = found;
  document.title = `Feedback · ${guide.title} — fhir.ch`;
  $('hero-eyebrow').textContent = `— Feedback · ${guide.title}`;
  $('fb-ig-title').textContent = guide.title;
  $('fb-ig-id').textContent = guide.id + (version ? ` · ${version}` : '');

  if (!guide.repository) {
    unknown(`Feedback on ${guide.title} cannot be sent from fhir.ch.`,
      'Please contact the editors at <a href="mailto:tc@hl7.ch">tc@hl7.ch</a>.');
    return;
  }

  const repoLink = Object.assign(document.createElement('a'), {
    href: `https://github.com/${guide.repository}`,
    target: '_blank',
    rel: 'noopener',
    textContent: guide.repository,
  });
  $('fb-repo').append(repoLink);
  $('fb-github-repo').textContent = guide.repository;
  show($('fb-target'), true);

  $('fb-page').value = normalizePage(params.get('page')).slice(0, RULES.page.max);
  $('fb-done-back').href = `${guideBaseUrl()}/`;
  for (const id of ['fb-title', 'fb-description', 'fb-page']) {
    $(id).addEventListener('input', refreshLinks);
  }
  for (const name of Object.keys(RULES)) {
    $(`fb-${name}`).addEventListener('input', () => setFieldError(name));
  }
  $('fb-about').addEventListener('focusin', startPowOnce);
  $('fb-about').addEventListener('input', startPowOnce);
  $('fb-form').addEventListener('submit', onSubmit);
  $('fb-done-again').addEventListener('click', again);
  refreshLinks();

  show($('fb-loading'), false);
  show($('fb-main'), true);
}

init();
