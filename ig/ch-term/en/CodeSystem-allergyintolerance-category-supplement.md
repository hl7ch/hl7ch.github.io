# CH AllergyIntolerance Category - CH Term (R4) v3.5.0

## CodeSystem: CH AllergyIntolerance Category 

This Code system is referenced in the definition of the following value sets:

* This CodeSystem Supplement is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "allergyintolerance-category-supplement",
  "url" : "http://fhir.ch/ig/ch-allergyintolerance/CodeSystem/allergyintolerance-category-supplement",
  "version" : "3.5.0",
  "name" : "AllergyIntoleranceCategory",
  "title" : "CH AllergyIntolerance Category",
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
  "description" : "Code supplement with translations of CHAllergyIntolerance category",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "content" : "supplement",
  "supplements" : "http://hl7.org/fhir/allergy-intolerance-category",
  "concept" : [{
    "code" : "food",
    "display" : "Food",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Lebensmittel"
    },
    {
      "language" : "fr-CH",
      "value" : "aliment"
    },
    {
      "language" : "it-CH",
      "value" : "alimento"
    }]
  },
  {
    "code" : "medication",
    "display" : "Medication",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Arzneimittel"
    },
    {
      "language" : "fr-CH",
      "value" : "médicament"
    },
    {
      "language" : "it-CH",
      "value" : "medicamento"
    }]
  },
  {
    "code" : "environment",
    "display" : "Environment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Umweltstoffe"
    },
    {
      "language" : "fr-CH",
      "value" : "environnement"
    },
    {
      "language" : "it-CH",
      "value" : "ambiente"
    }]
  },
  {
    "code" : "biologic",
    "display" : "Biologic",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Biologische Präparate"
    },
    {
      "language" : "fr-CH",
      "value" : "biologique"
    },
    {
      "language" : "it-CH",
      "value" : "biologico"
    }]
  }]
}

```
