# Swiss Exposure Risks Codesystem - CH VACD (R4) v7.0.0

## CodeSystem: Swiss Exposure Risks Codesystem 

This Code system is referenced in the definition of the following value sets:

* [Swiss Occupation Risks For Immunizations](ValueSet-ch-vacd-risks-occupation-vs.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-vacd-exposure-risks-cs",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2021-01-24T00:00:00+01:00"
    }
  }],
  "url" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-exposure-risks-cs",
  "version" : "7.0.0",
  "name" : "SwissExposureRisksCodesystem",
  "title" : "Swiss Exposure Risks Codesystem",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T10:51:05+00:00",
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
  "description" : "Exposure risks codes available in Switzerland.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 1,
  "concept" : [{
    "code" : "100002",
    "display" : "Social workers, prison staff, police with frequent contact with drug users",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sozialarbeiter, Gefängnispersonal, Polizei mit häufigem Kontakt zu Drogenkonsumenten"
    },
    {
      "language" : "fr-CH",
      "value" : "Travailleurs sociaux, personnel des prisons et de la police en contact fréquent avec des consommateurs de drogues"
    },
    {
      "language" : "it-CH",
      "value" : "Social workers, prison staff, police with frequent contact with drug users"
    },
    {
      "language" : "rm-CH",
      "value" : "Social workers, prison staff, police with frequent contact with drug users"
    },
    {
      "language" : "en-US",
      "value" : "Social workers, prison staff, police with frequent contact with drug users"
    }]
  }]
}

```
