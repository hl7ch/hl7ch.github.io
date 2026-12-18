# CH LAB-Report Codes for eGFR (MDRD) - CH LAB-Report (R4) v2.0.1

## ValueSet: CH LAB-Report Codes for eGFR (MDRD) 

 **References** 

* [CH LAB-Report Observation Results: eGFR - MDRD Profile for male and female Patients, components for blacks and non-blacks](StructureDefinition-ch-lab-observation-egfr-mdrd.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "observation-code-mdrd-male-female",
  "url" : "http://fhir.ch/ig/ch-lab-report/ValueSet/observation-code-mdrd-male-female",
  "version" : "2.0.1",
  "name" : "ObservationCodeMDRD",
  "title" : "CH LAB-Report Codes for eGFR (MDRD)",
  "status" : "draft",
  "experimental" : false,
  "date" : "2026-12-18T08:36:16+00:00",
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
  "description" : "ValueSet for the allowed eGFR among males and eGFR among females codes",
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
        "code" : "77147-7",
        "display" : "Glomerular filtration rate [Volume Rate/Area] in Serum, Plasma or Blood by Creatinine-based formula (MDRD)/1.73 sq M"
      },
      {
        "code" : "70969-1",
        "display" : "Glomerular filtration rate [Volume Rate/Area] in Serum, Plasma or Blood by Creatinine-based formula (MDRD)/1.73 sq M among male population"
      },
      {
        "code" : "50044-7",
        "display" : "Glomerular filtration rate [Volume Rate/Area] in Serum, Plasma or Blood by Creatinine-based formula (MDRD)/1.73 sq M among female population"
      }]
    }]
  }
}

```
