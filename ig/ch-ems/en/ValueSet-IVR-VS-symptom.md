# IVR Symptom - CH EMS (R4) v2.0.0

## ValueSet: IVR Symptom 

 **References** 

* [CH EMS Observation: Anamnesis Symptom](StructureDefinition-ch-ems-observation-anamnesissymptom.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-symptom",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-symptom",
  "version" : "2.0.0",
  "name" : "IVRVSsymptom",
  "title" : "IVR Symptom",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:51:20+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "List of symptoms of a patient.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "24199005",
        "display" : "Agitation"
      },
      {
        "code" : "267036007",
        "display" : "Dyspnea"
      },
      {
        "code" : "418107008",
        "display" : "Unconsciousness"
      },
      {
        "code" : "131148009",
        "display" : "Bleeding"
      },
      {
        "code" : "62315008",
        "display" : "Diarrhea"
      },
      {
        "code" : "422400008",
        "display" : "Vomiting"
      },
      {
        "code" : "386661006",
        "display" : "Fever"
      },
      {
        "code" : "3424008",
        "display" : "Tachycardia"
      },
      {
        "code" : "418363000",
        "display" : "Pruritus"
      },
      {
        "code" : "91175000",
        "display" : "Seizure"
      },
      {
        "code" : "44695005",
        "display" : "Paralysis"
      },
      {
        "code" : "80313002",
        "display" : "Palpitations"
      },
      {
        "code" : "21522001",
        "display" : "Abdominal pain"
      },
      {
        "code" : "29857009",
        "display" : "Chest pain"
      },
      {
        "code" : "162397003",
        "display" : "Pain in throat"
      },
      {
        "code" : "25064002",
        "display" : "Headache"
      },
      {
        "code" : "301354004",
        "display" : "Pain of ear"
      },
      {
        "code" : "161891005",
        "display" : "Backache"
      },
      {
        "code" : "27355003",
        "display" : "Toothache"
      },
      {
        "code" : "399153001",
        "display" : "Vertigo"
      },
      {
        "code" : "271594007",
        "display" : "Syncope"
      },
      {
        "code" : "247412007",
        "display" : "Childbirth pain"
      },
      {
        "code" : "422587007",
        "display" : "Nausea"
      },
      {
        "code" : "22253000",
        "display" : "Pain"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000055",
        "display" : "Not asked"
      },
      {
        "code" : "1000058",
        "display" : "No information"
      },
      {
        "code" : "1000057",
        "display" : "See attachment"
      }]
    }]
  }
}

```
