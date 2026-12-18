# Consent Status - CH ORF (R4) v3.0.3

## ValueSet: Consent Status 

 **References** 

* [CH ORF Consent Code](StructureDefinition-ch-orf-consentcode.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-orf-vs-consentstatus",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-consentstatus",
  "version" : "3.0.3",
  "name" : "ChOrfConsentStatus",
  "title" : "Consent Status",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:31:02+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value Set for CH ORF Consent Status",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-orf/CodeSystem/ch-orf-cs-consentstatus",
      "concept" : [{
        "code" : "ExplicitAgreement",
        "display" : "Patient is informed and has explicitly agreed"
      },
      {
        "code" : "Other",
        "display" : "Other situation such as 'implicit agreement', 'agreed by legal guardian' etc."
      }]
    },
    {
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "373068000",
        "display" : "Undetermined (qualifier value)"
      }]
    }]
  }
}

```
