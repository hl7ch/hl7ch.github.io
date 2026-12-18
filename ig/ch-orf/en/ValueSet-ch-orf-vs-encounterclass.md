# Encounter Class - CH ORF (R4) v3.0.3

## ValueSet: Encounter Class 

 **References** 

* [CH ORF Requested Encounter](StructureDefinition-ch-orf-encounter.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-orf-vs-encounterclass",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-encounterclass",
  "version" : "3.0.3",
  "name" : "ChOrfEncounterClass",
  "title" : "Encounter Class",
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
  "description" : "Value Set for CH ORF Encounter Class",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
      "version" : "11.0.0",
      "concept" : [{
        "code" : "AMB"
      },
      {
        "code" : "IMP"
      },
      {
        "code" : "EMER"
      }]
    }]
  }
}

```
