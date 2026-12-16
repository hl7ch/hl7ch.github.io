# eCH-011 MaritalData Separation VS - CH Term (R4) v3.5.0

## ValueSet: eCH-011 MaritalData Separation VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ech-11-maritaldata-separation) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ech-11-maritaldata-separation",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ech-11-maritaldata-separation",
  "version" : "3.5.0",
  "name" : "ECH11MaritaldataSeparation",
  "title" : "eCH-011 MaritalData Separation VS",
  "status" : "active",
  "experimental" : false,
  "date" : "2020-10-14",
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
  "description" : "eCH-011 defines maritalData separation types",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/ech-11-maritaldata-separation",
      "concept" : [{
        "code" : "1",
        "display" : "freiwillig getrennt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "freiwillig getrennt"
        },
        {
          "language" : "fr-CH",
          "value" : "Séparation de fait"
        },
        {
          "language" : "it-CH",
          "value" : "Separato/a volontariamente"
        }]
      },
      {
        "code" : "2",
        "display" : "gerichtlich getrennt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "gerichtlich getrennt"
        },
        {
          "language" : "fr-CH",
          "value" : "Séparation légale"
        },
        {
          "language" : "it-CH",
          "value" : "Separato/a giudizialmente"
        }]
      }]
    }]
  }
}

```
