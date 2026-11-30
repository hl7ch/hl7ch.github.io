# Test94 - If warning is ignored for Binding for path (.+) has no source - CH ELM (R4) v1.16.0

## TestScript: Test94 - If warning is ignored for Binding for path (.+) has no source 



## Resource Content

```json
{
  "resourceType" : "TestScript",
  "id" : "Test94-Ignore-Source-Warning",
  "url" : "http://fhir.ch/ig/ch-elm/TestScript/Test94-Ignore-Source-Warning",
  "version" : "1.16.0",
  "name" : "Test94IgnoreSourceWarning",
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
  "description" : "Test script to verify that warning Binding for path (.+) has no source, so can't be checked",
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
      "reference" : "DocumentReference/Publish-1Doc-NeisseriaGonorrhoeae"
    }
  }],
  "test" : [{
    "name" : "Test94",
    "description" : "Test script to verify that warning Binding for path (.+) has no source, so can't be checked",
    "action" : [{
      "operation" : {
        "type" : {
          "system" : "http://terminology.hl7.org/CodeSystem/testscript-operation-codes",
          "code" : "validate"
        },
        "description" : "validate",
        "contentType" : "application/fhir+json",
        "encodeRequestUrl" : true,
        "params" : "profile=http://fhir.ch/ig/ch-elm/StructureDefinition/PublishDocumentReference",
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
        "description" : "Confirm that we have no errors.",
        "expression" : "issue.where(severity='error' or severity='fatal').count()=0",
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
        "description" : "Check slicing fails",
        "expression" : "issue.where(severity='information' and diagnostics.matches('Binding for path (.+) has no source, so can\\'t be checked')).count() = 0",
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
