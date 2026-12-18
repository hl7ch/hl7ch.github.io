# UC 1: Examination 23.01.2025 (Mother) - CH EPREG (R4) v1.0.1

## Example Encounter: UC 1: Examination 23.01.2025 (Mother)



## Resource Content

```json
{
  "resourceType" : "Encounter",
  "id" : "UC1-EncounterMother20250123",
  "language" : "de-CH",
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-epreg/StructureDefinition/ch-epreg-ext-examination-sequence",
    "valuePositiveInt" : 7
  }],
  "status" : "finished",
  "class" : {
    "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
    "code" : "AMB",
    "display" : "ambulatory"
  },
  "subject" : {
    "reference" : "Patient/UC1-KatrinKinderlieb"
  },
  "participant" : [{
    "individual" : {
      "reference" : "PractitionerRole/UC1-PetraSectionataAtFrauenzimmer"
    }
  }],
  "period" : {
    "start" : "2025-01-23",
    "end" : "2025-01-23"
  }
}

```
