# CH LAB-Report Codes for eGFR in CKD-EPI 2021 - CH LAB-Report (R4) v2.0.1

## ValueSet: CH LAB-Report Codes for eGFR in CKD-EPI 2021 

 **References** 

* [CH LAB-Report Observation Results: eGFR-CKD-EPI(AS) 2021 Creatinin/Cystatin-C based Profile](StructureDefinition-ch-lab-observation-egfr-ckd-epi-2021.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "observation-code-cdk-epi-2021",
  "url" : "http://fhir.ch/ig/ch-lab-report/ValueSet/observation-code-cdk-epi-2021",
  "version" : "2.0.1",
  "name" : "ObservationCode_CDK_EPI_2021",
  "title" : "CH LAB-Report Codes for eGFR in CKD-EPI 2021",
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
  "description" : "ValueSet for the allowed eGFRcr and eGFRcr-cys codes, has no race term",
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
        "code" : "98979-8",
        "display" : "Glomerular filtration rate [Volume Rate/Area] in Serum, Plasma or Blood by Creatinine-based formula (CKD-EPI 2021)/1.73 sq M"
      },
      {
        "code" : "98980-6",
        "display" : "Glomerular filtration rate [Volume Rate/Area] in Serum, Plasma or Blood by Creatinine and Cystatin C-based formula (CKD-EPI 2021)/1.73 sq M"
      }]
    }]
  }
}

```
