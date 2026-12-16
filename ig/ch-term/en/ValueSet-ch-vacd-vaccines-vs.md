# CH VACD All Swiss Vaccine Codes - CH Term (R4) v3.5.0

## ValueSet: CH VACD All Swiss Vaccine Codes 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ch-vacd-vaccines-vs) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-vaccines-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-vaccines-vs",
  "version" : "3.5.0",
  "name" : "SwissVaccines",
  "title" : "CH VACD All Swiss Vaccine Codes",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-16T17:33:40+00:00",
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
  "description" : "The list of vaccines available (Swissmedic authorized) or earlier available in Switzerland.",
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
        "code" : "787859002",
        "display" : "Vaccine product (medicinal product)"
      }]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-swissmedic-vaccines-vs"]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-oldswiss-vaccines-vs"]
    }]
  }
}

```
