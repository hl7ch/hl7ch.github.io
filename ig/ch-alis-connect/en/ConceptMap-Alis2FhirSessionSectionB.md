# ALIS SessionSectionB to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS SessionSectionB to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirSessionSectionB",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirSessionSectionB",
  "version" : "1.0.0",
  "name" : "Alis2FhirSessionSectionB",
  "title" : "ALIS SessionSectionB to FHIR Mapping",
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
  "description" : "Mapping of the ALIS SessionSectionB logical model to the FHIR SessionAnnexB extension (on ChargeItem).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/SessionSectionB",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-sessionannexb",
    "element" : [{
      "code" : "SessionSectionB.sessionIDSectionB",
      "target" : [{
        "code" : "Extension.extension:SessionIDSectionB.value[x]:valueUuid",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "SessionSectionB.assignedSessionSectionB",
      "target" : [{
        "code" : "Extension.extension:AssignedSessionSectionB.value[x]:valueUuid",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
