# Swiss Risks For Immunizations - CH VACD (R4) v7.0.0

## ValueSet: Swiss Risks For Immunizations 

 **References** 

* [CH VACD Medical Problems](StructureDefinition-ch-vacd-medical-problems.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-risks-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-risks-vs",
  "version" : "7.0.0",
  "name" : "SwissRisksForImmunizations",
  "title" : "Swiss Risks For Immunizations",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T10:46:50+00:00",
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
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "The medical and exposition risks used in Switzerland.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-risks-medical-vs"]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-risks-social-vs"]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-risks-occupation-vs"]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-risks-preillness-vs"]
    }]
  }
}

```
