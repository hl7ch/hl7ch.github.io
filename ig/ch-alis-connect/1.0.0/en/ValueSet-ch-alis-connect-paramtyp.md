# CH ALIS ParamTyp ValueSet - CH ALIS Connect (R4) v1.0.0

## ValueSet: CH ALIS ParamTyp ValueSet 

 **References** 

* [CH ALIS Extension ParameterV40](StructureDefinition-ch-alis-connect-ext-parameterv40.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-alis-connect-paramtyp",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ValueSet/ch-alis-connect-paramtyp",
  "version" : "1.0.0",
  "name" : "ChAlisParamTyp",
  "title" : "CH ALIS ParamTyp ValueSet",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This value set defines the ParamTyp, which are displayed via CH ALIS Extension ParameterV40.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-paramtyp"
    }]
  }
}

```
