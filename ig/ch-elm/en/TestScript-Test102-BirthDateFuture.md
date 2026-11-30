# Test102-BirthDateFuture - CH ELM (R4) v1.16.0

## TestScript: Test102-BirthDateFuture 



## Resource Content

```json
{
  "resourceType" : "TestScript",
  "id" : "Test102-BirthDateFuture",
  "url" : "http://fhir.ch/ig/ch-elm/TestScript/Test102-BirthDateFuture",
  "version" : "1.16.0",
  "name" : "Test102BirthDateFuture",
  "status" : "active",
  "date" : "2026-11-30T10:22:50+00:00",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "Test102: Verify that Birthdate in the future raises an error",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fixture" : [{
    "id" : "inputdata",
    "autocreate" : false,
    "autodelete" : false,
    "resource" : {
      "reference" : "Binary/Test102-Bundle-BirthDateFuture"
    }
  }],
  "test" : [{
    "name" : "Test102BirthDateFuture",
    "description" : "Test102: Verify that BirthDate in the future raises an error",
    "action" : [{
      "operation" : {
        "type" : {
          "system" : "http://terminology.hl7.org/CodeSystem/testscript-operation-codes",
          "code" : "validate"
        },
        "description" : "validate",
        "contentType" : "application/fhir+json",
        "encodeRequestUrl" : true,
        "params" : "profile=http://fhir.ch/ig/ch-elm/StructureDefinition/ch-elm-document-strict",
        "sourceId" : "inputdata"
      }
    },
    {
      "assert" : {
        "description" : "Confirm that the returned HTTP status is 200(OK).",
        "direction" : "response",
        "responseCode" : "200",
        "warningOnly" : false
      }
    },
    {
      "assert" : {
        "description" : "Confirm that the returned resource is an OperationOutcome.",
        "expression" : "is(FHIR.OperationOutcome)",
        "_expression" : {
          "extension" : [{
            "url" : "http://hl7.org/fhir/4.0/StructureDefinition/extension-Expression.language",
            "valueCode" : "text/fhirpath"
          }]
        },
        "value" : "true",
        "warningOnly" : false
      }
    },
    {
      "assert" : {
        "description" : "Confirm that we have errors.",
        "expression" : "issue.where(severity='error' or severity='fatal').count()>0",
        "_expression" : {
          "extension" : [{
            "url" : "http://hl7.org/fhir/4.0/StructureDefinition/extension-Expression.language",
            "valueCode" : "text/fhirpath"
          }]
        },
        "value" : "true",
        "warningOnly" : false
      }
    }]
  }]
}

```
