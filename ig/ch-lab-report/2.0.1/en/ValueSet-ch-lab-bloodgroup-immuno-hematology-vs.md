# CH LAB-Report BloodGroup Immunohematology Tests (SNOMED CT coded procedures) - CH LAB-Report (R4) v2.0.1

## ValueSet: CH LAB-Report BloodGroup Immunohematology Tests (SNOMED CT coded procedures) 

 **References** 

This value set is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-lab-bloodgroup-immuno-hematology-vs",
  "url" : "http://fhir.ch/ig/ch-lab-report/ValueSet/ch-lab-bloodgroup-immuno-hematology-vs",
  "version" : "2.0.1",
  "name" : "ChLabBloodGroupImmunoHematology",
  "title" : "CH LAB-Report BloodGroup Immunohematology Tests (SNOMED CT coded procedures)",
  "status" : "draft",
  "experimental" : false,
  "date" : "2024-05-10T10:21:46+00:00",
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
  "description" : "This value set is used in the ChLabObservationBloodGroup profile. It contains Laboratory tests related to immunohematology",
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
      "filter" : [{
        "property" : "concept",
        "op" : "descendent-of",
        "value" : "127795003"
      }]
    }]
  }
}

```
