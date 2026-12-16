# eCH-011 Sex VS - CH Term (R4) v3.5.0

## ValueSet: eCH-011 Sex VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ech-11-sex) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ech-11-sex",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ech-11-sex",
  "version" : "3.5.0",
  "name" : "ECH11Sex",
  "title" : "eCH-011 Sex VS",
  "status" : "active",
  "experimental" : false,
  "date" : "2018-11-12",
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
  "description" : "eCH-011 defines these sex types",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/ech-11-sex",
      "concept" : [{
        "code" : "1",
        "display" : "männlich",
        "designation" : [{
          "language" : "de-CH",
          "value" : "männlich"
        },
        {
          "language" : "fr-CH",
          "value" : "masculin"
        },
        {
          "language" : "it-CH",
          "value" : "sesso maschile"
        }]
      },
      {
        "code" : "2",
        "display" : "weiblich",
        "designation" : [{
          "language" : "de-CH",
          "value" : "weiblich"
        },
        {
          "language" : "fr-CH",
          "value" : "féminin"
        },
        {
          "language" : "it-CH",
          "value" : "sesso femminile"
        }]
      },
      {
        "code" : "3",
        "display" : "unbestimmt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "unbestimmt"
        },
        {
          "language" : "fr-CH",
          "value" : "indéterminé"
        },
        {
          "language" : "it-CH",
          "value" : "indeterminato"
        }]
      }]
    }]
  }
}

```
