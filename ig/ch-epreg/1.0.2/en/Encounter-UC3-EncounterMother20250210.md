# UC 3: Examination 10.02.2025 - CH EPREG (R4) v1.0.2

## Example Encounter: UC 3: Examination 10.02.2025



## Resource Content

```json
{
  "resourceType" : "Encounter",
  "id" : "UC3-EncounterMother20250210",
  "language" : "de-CH",
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-ext-examination-sequence",
    "valuePositiveInt" : 1
  }],
  "status" : "finished",
  "class" : {
    "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
    "code" : "AMB",
    "display" : "ambulatory"
  },
  "subject" : {
    "reference" : "Patient/UC3-SophieDoppelherz"
  },
  "participant" : [{
    "individual" : {
      "reference" : "PractitionerRole/UC3-ClaudiaFruehblickAtFrauenzimmer"
    }
  }],
  "period" : {
    "start" : "2025-02-10",
    "end" : "2025-02-10"
  }
}

```
