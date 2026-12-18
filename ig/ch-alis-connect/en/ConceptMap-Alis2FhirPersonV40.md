# ALIS PersonV40 to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS PersonV40 to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirPersonV40",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirPersonV40",
  "version" : "1.0.0",
  "name" : "Alis2FhirPersonV40",
  "title" : "ALIS PersonV40 to FHIR Mapping",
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
  "description" : "Mapping of the ALIS PersonV40 logical model to the FHIR ChargeItem.performer element.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/PersonV40",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem",
    "element" : [{
      "code" : "PersonV40",
      "target" : [{
        "code" : "ChargeItem.performer",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "PersonV40.personTyp",
      "target" : [{
        "code" : "ChargeItem.performer.function.coding.code",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "PersonV40.personID",
      "target" : [{
        "code" : "ChargeItem.performer.actor.identifier.value",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
