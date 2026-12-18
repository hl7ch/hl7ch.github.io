# SwissMedicalSpecialities - CH ALIS Connect (R4) v1.0.0

## ValueSet: SwissMedicalSpecialities 

 **References** 

* [CH ALIS Extension SectionCode](StructureDefinition-ch-alis-connect-ext-sectioncode.md)
* [CH ALIS Extension ServiceAssignment](StructureDefinition-ch-alis-connect-ext-serviceassignment.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "SwissMedicalSpecialities",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ValueSet/SwissMedicalSpecialities",
  "version" : "1.0.0",
  "name" : "SwissMedicalSpecialities",
  "title" : "SwissMedicalSpecialities",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:47:43+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "ValueSet for Swiss medical specialty areas (Fachbereiche) used in ambulatory care settings. Based on the regulation document 'Reglement Fachbereiche inkl. Liste der Fachbereiche' valid from January 1, 2026. Declared as fragment: only the codes actually referenced in this IG are listed here.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/swiss-medical-specialties"
    }],
    "exclude" : [{
      "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/swiss-medical-specialties",
      "filter" : [{
        "property" : "notSelectable",
        "op" : "=",
        "value" : "true"
      }]
    }]
  }
}

```
