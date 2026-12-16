# eCH-010 Address Line Type - CH Term (R4) v3.5.0

## ValueSet: eCH-010 Address Line Type 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ech-10-linetype) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ech-10-linetype",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ech-10-linetype",
  "version" : "3.5.0",
  "name" : "ECH10AddressLine",
  "title" : "eCH-010 Address Line Type",
  "status" : "active",
  "experimental" : false,
  "date" : "2018-11-27",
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
  "description" : "eCH-010 defines different address lines (addressLine1,2 and street)",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/ech-10",
      "concept" : [{
        "code" : "addressLine1",
        "display" : "addressLine1",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Adresszeile 1 (optional)"
        },
        {
          "language" : "fr-CH",
          "value" : "Ligne d’adresse 1 (facultatif)"
        }]
      },
      {
        "code" : "addressLine2",
        "display" : "addressLine2",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Adresszeile 2 (optional)"
        },
        {
          "language" : "fr-CH",
          "value" : "Ligne d’adresse 2 (facultatif)"
        }]
      },
      {
        "code" : "street",
        "display" : "street",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Adressierung Strasse / Wohnung (optional)"
        },
        {
          "language" : "fr-CH",
          "value" : "Adressage rue / appartement (facultatif)"
        }]
      },
      {
        "code" : "postOfficeBoxText",
        "display" : "postOfficeBoxText",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Adressierung Postfach (optional)"
        },
        {
          "language" : "fr-CH",
          "value" : "Adressage case postale (facultatif)"
        }]
      }]
    }]
  }
}

```
