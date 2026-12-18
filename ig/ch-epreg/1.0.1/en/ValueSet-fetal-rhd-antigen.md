# CH EPREG VS: Fetal RhD Antigen - CH EPREG (R4) v1.0.1

## ValueSet: CH EPREG VS: Fetal RhD Antigen 

 **References** 

* [CH EPREG Observation (Lab): Fetal RhD](StructureDefinition-ch-epreg-observation-fetal-rhd.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "fetal-rhd-antigen",
  "url" : "http://fhir.ch/ig/ch-epreg/ValueSet/fetal-rhd-antigen",
  "version" : "1.0.1",
  "name" : "FetalRhDAntigen",
  "title" : "CH EPREG VS: Fetal RhD Antigen",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T07:03:09+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "This value set includes LOINC codes for the fetal Rhesus D determination.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "LA22747-2",
        "display" : "RhD positive"
      },
      {
        "code" : "LA22748-0",
        "display" : "RhD negative"
      }]
    }]
  }
}

```
