# CH VACD Route of Administration for Immunization - CH Term (R4) v3.5.0

## ValueSet: CH VACD Route of Administration for Immunization 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ch-vacd-route-of-administration-vs) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-route-of-administration-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-route-of-administration-vs",
  "version" : "3.5.0",
  "name" : "RouteOfAdministrationImmunization",
  "title" : "CH VACD Route of Administration for Immunization",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-16T17:24:27+00:00",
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
  "description" : "The route of immunization administration codes. This list is only a sublist of the List used for eMedication.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://standardterms.edqm.eu",
      "concept" : [{
        "code" : "20030000",
        "display" : "Intradermal use",
        "designation" : [{
          "language" : "de-CH",
          "value" : "intradermale Anwendung"
        },
        {
          "language" : "fr-CH",
          "value" : "Voie intradermique"
        },
        {
          "language" : "it-CH",
          "value" : "Uso intradermico"
        },
        {
          "language" : "rm-CH",
          "value" : "applicaziun intradermala"
        },
        {
          "language" : "en",
          "value" : "Intradermal use"
        }]
      },
      {
        "code" : "20035000",
        "display" : "Intramuscular use",
        "designation" : [{
          "language" : "de-CH",
          "value" : "intramuskuläre Anwendung"
        },
        {
          "language" : "fr-CH",
          "value" : "Voie intramusculaire"
        },
        {
          "language" : "it-CH",
          "value" : "Uso intramuscolare"
        },
        {
          "language" : "rm-CH",
          "value" : "applicaziun intramusculara"
        },
        {
          "language" : "en",
          "value" : "Intramuscular use"
        }]
      },
      {
        "code" : "20049000",
        "display" : "Nasal use",
        "designation" : [{
          "language" : "de-CH",
          "value" : "nasale Anwendung"
        },
        {
          "language" : "fr-CH",
          "value" : "Voie nasale"
        },
        {
          "language" : "it-CH",
          "value" : "Uso nasale"
        },
        {
          "language" : "rm-CH",
          "value" : "applicaziun nasala"
        },
        {
          "language" : "en",
          "value" : "Nasal use"
        }]
      },
      {
        "code" : "20053000",
        "display" : "Oral use",
        "designation" : [{
          "language" : "de-CH",
          "value" : "zum Einnehmen"
        },
        {
          "language" : "fr-CH",
          "value" : "Voie orale"
        },
        {
          "language" : "it-CH",
          "value" : "Uso orale"
        },
        {
          "language" : "rm-CH",
          "value" : "applicaziun orala"
        },
        {
          "language" : "en",
          "value" : "Oral use"
        }]
      },
      {
        "code" : "20066000",
        "display" : "Subcutaneous use",
        "designation" : [{
          "language" : "de-CH",
          "value" : "subkutane Anwendung"
        },
        {
          "language" : "fr-CH",
          "value" : "Voie sous-cutanée"
        },
        {
          "language" : "it-CH",
          "value" : "Uso sottocutaneo"
        },
        {
          "language" : "rm-CH",
          "value" : "applicaziun subcutana"
        },
        {
          "language" : "en",
          "value" : "Subcutaneous use"
        }]
      }]
    }]
  }
}

```
