# UC 1.1.: Familien Hausarzt - CH IPS (R4) v2.0.1

## Example Practitioner: UC 1.1.: Familien Hausarzt

Profile: [CH IPS Practitioner](StructureDefinition-ch-ips-practitioner.md)

Familien Hausarzt (urn:oid:2.51.1.3#GLN#7601000121219)

-------



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "FamilienHausarzt",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000121219"
  }],
  "name" : [{
    "family" : "Hausarzt",
    "given" : ["Familien"]
  }]
}

```
