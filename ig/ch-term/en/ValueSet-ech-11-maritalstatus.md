# eCH-011 MaritalStatus VS - CH Term (R4) v3.5.0

## ValueSet: eCH-011 MaritalStatus VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ech-11-maritalstatus) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ech-11-maritalstatus",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ech-11-maritalstatus",
  "version" : "3.5.0",
  "name" : "ECH11MaritalStatus",
  "title" : "eCH-011 MaritalStatus VS",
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
  "description" : "eCH-011 defines maritalStaus Types",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/ech-11-maritalstatus",
      "concept" : [{
        "code" : "1",
        "display" : "ledig",
        "designation" : [{
          "language" : "de-CH",
          "value" : "ledig"
        },
        {
          "language" : "fr-CH",
          "value" : "célibataire"
        },
        {
          "language" : "it-CH",
          "value" : "celibe/nubile"
        }]
      },
      {
        "code" : "2",
        "display" : "verheiratet",
        "designation" : [{
          "language" : "de-CH",
          "value" : "verheiratet"
        },
        {
          "language" : "fr-CH",
          "value" : "marié-e"
        },
        {
          "language" : "it-CH",
          "value" : "coniugato/a"
        }]
      },
      {
        "code" : "3",
        "display" : "verwitwet",
        "designation" : [{
          "language" : "de-CH",
          "value" : "verwitwet"
        },
        {
          "language" : "fr-CH",
          "value" : "veuf/veuve"
        },
        {
          "language" : "it-CH",
          "value" : "vedovo/vedova"
        }]
      },
      {
        "code" : "4",
        "display" : "geschieden",
        "designation" : [{
          "language" : "de-CH",
          "value" : "geschieden"
        },
        {
          "language" : "fr-CH",
          "value" : "divorcé-e"
        },
        {
          "language" : "it-CH",
          "value" : "divorziato/a"
        }]
      },
      {
        "code" : "5",
        "display" : "unverheiratet",
        "designation" : [{
          "language" : "de-CH",
          "value" : "unverheiratet"
        },
        {
          "language" : "fr-CH",
          "value" : "non marié-e"
        },
        {
          "language" : "it-CH",
          "value" : "non coniugato/a"
        }]
      },
      {
        "code" : "6",
        "display" : "in eingetragener Partnerschaft",
        "designation" : [{
          "language" : "de-CH",
          "value" : "in eingetragener Partnerschaft"
        },
        {
          "language" : "fr-CH",
          "value" : "lié-e par un partenariat enregistré"
        },
        {
          "language" : "it-CH",
          "value" : "in unione domestica registrata"
        }]
      },
      {
        "code" : "7",
        "display" : "aufgelöste Partnerschaft",
        "designation" : [{
          "language" : "de-CH",
          "value" : "aufgelöste Partnerschaft"
        },
        {
          "language" : "fr-CH",
          "value" : "partenariat dissous"
        },
        {
          "language" : "it-CH",
          "value" : "unione domestica sciolta"
        }]
      },
      {
        "code" : "9",
        "display" : "unbekannt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "unbekannt"
        },
        {
          "language" : "fr-CH",
          "value" : "inconnu"
        },
        {
          "language" : "it-CH",
          "value" : "sconosciuto"
        }]
      }]
    }]
  }
}

```
