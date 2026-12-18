# CH LAB-Report Codes for Erythrocyte Distribuiton Width Test - CH LAB-Report (R4) v2.0.1

## ValueSet: CH LAB-Report Codes for Erythrocyte Distribuiton Width Test 

 **References** 

* [CH LAB-Report Observation Results CBC Panel - Blood by Automated count, Results in sliced component](StructureDefinition-ch-lab-observation-cbc.md)
* [CH LAB-Report Observation Results: Erythrocyte distribution width by Automated count](StructureDefinition-ch-lab-observation-results-ery-distribution-width.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "observation-code-entsvol-ratio",
  "url" : "http://fhir.ch/ig/ch-lab-report/ValueSet/observation-code-entsvol-ratio",
  "version" : "2.0.1",
  "name" : "ObservationCodeEntvolRatio",
  "title" : "CH LAB-Report Codes for Erythrocyte Distribuiton Width Test",
  "status" : "draft",
  "experimental" : false,
  "date" : "2026-12-18T08:32:30+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch"
    }]
  },
  {
    "name" : "Marcel Hanselmann",
    "telecom" : [{
      "system" : "email",
      "value" : "laborprojektgruppe@gmail.com",
      "use" : "work"
    }]
  }],
  "description" : "ValueSet for the allowed codes ENTVOL and RATIO",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "788-0",
        "display" : "Erythrocyte [DistWidth] in Blood by Automated count"
      }]
    }]
  }
}

```
