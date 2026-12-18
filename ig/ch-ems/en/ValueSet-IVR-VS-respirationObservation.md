# IVR Respiration Observation - CH EMS (R4) v2.0.1

## ValueSet: IVR Respiration Observation 

 **References** 

* [CH EMS Observation: Breathing](StructureDefinition-ch-ems-observation-breathing.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-respirationObservation",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-respirationObservation",
  "version" : "2.0.1",
  "name" : "IVRVSrespirationObservation",
  "title" : "IVR Respiration Observation",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:51:14+00:00",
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
  "description" : "List of findings in the assessment of breathing.",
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
        "code" : "1023001",
        "display" : "Apnea"
      },
      {
        "code" : "267036007",
        "display" : "Dyspnea"
      },
      {
        "code" : "86684002",
        "display" : "Bradypnea"
      },
      {
        "code" : "271823003",
        "display" : "Tachypnea"
      },
      {
        "code" : "23141003",
        "display" : "Gasping respiration"
      },
      {
        "code" : "3415004",
        "display" : "Cyanosis"
      },
      {
        "code" : "221360009",
        "display" : "Spasticity"
      },
      {
        "code" : "44416002",
        "display" : "Airway constriction"
      },
      {
        "code" : "58840004",
        "display" : "Decreased breath sounds"
      },
      {
        "code" : "65949001",
        "display" : "Increased breath sounds"
      },
      {
        "code" : "371820004",
        "display" : "Patient ventilated"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000075",
        "display" : "Stridor links"
      },
      {
        "code" : "1000076",
        "display" : "Stridor rechts"
      },
      {
        "code" : "1000077",
        "display" : "Respiratory crackles left"
      },
      {
        "code" : "1000078",
        "display" : "Respiratory crackles right"
      }]
    }]
  }
}

```
