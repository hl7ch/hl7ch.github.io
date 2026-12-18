# CH EPREG VS: Blood Group - CH EPREG (R4) v1.0.1

## ValueSet: CH EPREG VS: Blood Group 

 **References** 

* [CH EPREG Observation (Lab): Blood Group](StructureDefinition-ch-epreg-observation-blood-group.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "blood-group",
  "url" : "http://fhir.ch/ig/ch-epreg/ValueSet/blood-group",
  "version" : "1.0.1",
  "name" : "BloodGroup",
  "title" : "CH EPREG VS: Blood Group",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T07:06:39+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "This value set includes SNOMED CT codes for blood group findings.",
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
        "code" : "112144000",
        "display" : "Blood group A (finding)"
      },
      {
        "code" : "278149003",
        "display" : "Blood group A Rh(D) positive (finding)"
      },
      {
        "code" : "278152006",
        "display" : "Blood group A Rh(D) negative (finding)"
      },
      {
        "code" : "112149005",
        "display" : "Blood group B (finding)"
      },
      {
        "code" : "278150003",
        "display" : "Blood group B Rh(D) positive (finding)"
      },
      {
        "code" : "278153001",
        "display" : "Blood group B Rh(D) negative (finding)"
      },
      {
        "code" : "165743006",
        "display" : "Blood group AB (finding)"
      },
      {
        "code" : "278151004",
        "display" : "Blood group AB Rh(D) positive (finding)"
      },
      {
        "code" : "278154007",
        "display" : "Blood group AB Rh(D) negative (finding)"
      },
      {
        "code" : "58460004",
        "display" : "Blood group O (finding)"
      },
      {
        "code" : "278147001",
        "display" : "Blood group O Rh(D) positive (finding)"
      },
      {
        "code" : "278148006",
        "display" : "Blood group O Rh(D) negative (finding)"
      },
      {
        "code" : "165747007",
        "display" : "RhD positive (finding)"
      },
      {
        "code" : "165746003",
        "display" : "RhD negative (finding)"
      }]
    }]
  }
}

```
