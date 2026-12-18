# Clinical Document Types - CH EMR (R4) v1.0.0

## ValueSet: Clinical Document Types 

 **References** 

* [CH Emergency Record DocumentReference](StructureDefinition-ch-emr-documentreference.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-clinical-document-types-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-clinical-document-types-vs",
  "version" : "1.0.0",
  "name" : "ChEmrClinicalDocumentTypesVS",
  "title" : "Clinical Document Types",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-05-26",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value Set for clinical document types",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "4191000179101"
      },
      {
        "code" : "422735006"
      },
      {
        "code" : "772790007"
      },
      {
        "code" : "1264561001"
      }]
    }]
  }
}

```
