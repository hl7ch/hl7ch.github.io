# eCH-0046 Email Category CS - CH Term (R4) v3.5.0

## CodeSystem: eCH-0046 Email Category CS 

This Code system is referenced in the definition of the following value sets:

* [eCH-0046 Email Category VS](ValueSet-ech-46-emailcategory.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ech-46-emailcategory",
  "url" : "http://fhir.ch/ig/ch-core/CodeSystem/ech-46-emailcategory",
  "version" : "3.5.0",
  "name" : "ECH46EmailCategory",
  "title" : "eCH-0046 Email Category CS",
  "status" : "active",
  "experimental" : false,
  "date" : "2023-03-10",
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
  "description" : "eCH-0046 defines different types for e-mail categories. See https://www.ech.ch/de/ech/ech-0046/5.0 4.3.1 emailCategory",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "concept" : [{
    "code" : "1",
    "display" : "private",
    "designation" : [{
      "language" : "de-CH",
      "value" : "private Email-Adresse"
    },
    {
      "language" : "fr-CH",
      "value" : "adresse E-Mail privée"
    }]
  },
  {
    "code" : "2",
    "display" : "business",
    "designation" : [{
      "language" : "de-CH",
      "value" : "geschäftliche Email-Adresse"
    },
    {
      "language" : "fr-CH",
      "value" : "adresse E-Mail commerciale"
    }]
  }]
}

```
