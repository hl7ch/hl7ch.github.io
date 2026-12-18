# ChUmzhConnectCapabilityStatement - CH UMZH Connect IG (R4) v1.0.0

## CapabilityStatement: ChUmzhConnectCapabilityStatement 

 [Raw OpenAPI-Swagger Definition file](../ChUmzhConnectCapabilityStatement.openapi.json) | [Download](../ChUmzhConnectCapabilityStatement.openapi.json) 



## Resource Content

```json
{
  "resourceType" : "CapabilityStatement",
  "id" : "ChUmzhConnectCapabilityStatement",
  "url" : "http://fhir.ch/ig/ch-umzh-connect/CapabilityStatement/ChUmzhConnectCapabilityStatement",
  "version" : "1.0.0",
  "name" : "UMZHconnectRestServer",
  "status" : "active",
  "date" : "2026-01-27T16:12:05.435+01:00",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "UMZH Connect API requirements. This CapabilityStatement applies to both the [Placer](ActorDefinition-ch-umzh-connect-placer.html) and [Fulfiller](ActorDefinition-ch-umzh-connect-fulfiller.html) server roles. The required interactions overlap significantly; the applicable subset depends on the actor role:\n- **Placer server** — hosts the ServiceRequest and all referenced clinical resources. \\\nThe Fulfiller queries these via `read` and `search`.\n- **Fulfiller server** — hosts the Coordination Task and related output resources. \\\nThe Placer creates it via `create`, applies selective updates via `update`, and queries via `read` and `search`.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "kind" : "requirements",
  "fhirVersion" : "4.0.1",
  "format" : ["application/fhir+json"],
  "rest" : [{
    "mode" : "server",
    "resource" : [{
      "type" : "AllergyIntolerance",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for AllergyIntolerance resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the AllergyIntolerance resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Appointment",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Appointment resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Appointment resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Condition",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Condition resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Condition resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Coverage",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Coverage resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Coverage resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "DiagnosticReport",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for DiagnosticReport resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the DiagnosticReport resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchInclude" : ["DiagnosticReport:result"],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "DocumentReference",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for DocumentReference resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the DocumentReference resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "ImagingStudy",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for ImagingStudy resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the ImagingStudy resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Immunization",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Immunization resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Immunization resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Medication",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Medication resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Medication resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "MedicationStatement",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for MedicationStatement resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the MedicationStatement resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchInclude" : ["MedicationStatement:medication"],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Observation",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Observation resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Observation resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Organization",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Organization resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Organization resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Patient",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Patient resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Patient resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Practitioner",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Practitioner resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Practitioner resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "PractitionerRole",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for PractitionerRole resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the PractitionerRole resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchInclude" : ["PractitionerRole:practitioner"],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Procedure",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Procedure resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the Procedure resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Questionnaire",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Questionnaire definitions. Questionnaire is a definitional artefact shared across workflows; it carries no patient data and is **not** context-gated."
      },
      {
        "code" : "read",
        "documentation" : "Read a Questionnaire by logical id. Definitional content — **not** context-gated."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact"
      },
      {
        "name" : "url",
        "definition" : "http://hl7.org/fhir/SearchParameter/Questionnaire-url",
        "type" : "uri",
        "documentation" : "Canonical URL of the Questionnaire. Used to resolve a Questionnaire referenced by canonical."
      }]
    },
    {
      "type" : "QuestionnaireResponse",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for QuestionnaireResponse resources. Returns only resources within the token's context graph."
      },
      {
        "code" : "read",
        "documentation" : "Returns the QuestionnaireResponse resource by logical id. The resource is returned only if it is within the token's context graph. Requests for resources outside the context graph are rejected with `403 Forbidden`."
      }],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "ServiceRequest",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for ServiceRequests. Returns only ServiceRequests reachable from the token's context — in practice, the single ServiceRequest named by the token. `_id` is mandatory; `_include` is supported to materialise the workflow graph in one round-trip, and each included resource is itself subject to the context graph check. `_include:iterate` MAY be supported for the `_include` targets of the included resource types."
      },
      {
        "code" : "read",
        "documentation" : "Read a ServiceRequest by logical id. Returns the resource only if `{id}` matches the token's context."
      }],
      "searchInclude" : ["ServiceRequest:patient",
      "ServiceRequest:subject",
      "ServiceRequest:requester",
      "ServiceRequest:reason-reference",
      "ServiceRequest:supporting-info",
      "ServiceRequest:insurance"],
      "searchParam" : [{
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact. **Mandatory** — searches without `_id` are not supported on this resource."
      }]
    },
    {
      "type" : "Task",
      "interaction" : [{
        "code" : "search-type",
        "documentation" : "Search for Tasks. Implicitly scoped to Tasks where the calling identity is `Task.requester` — the server SHALL enforce this filter regardless of the parameters supplied by the client. A client cannot widen the result set by omitting the `requester` parameter. Task is **not** context-gated; it is the entry-point resource on the Fulfiller. `_include:iterate` MAY be supported for the `_include` targets of the included resource types."
      },
      {
        "code" : "update",
        "documentation" : "Update of a Task. Allowed if the calling identity is `Task.requester`. The submitted Task SHALL be identical to the stored Task except for `Task.status` set to `cancelled`, optionally with an added `Task.statusReason` (while `requested` or `accepted`), or added entries in `Task.input` and a removed `Task.businessStatus` (while `Task.businessStatus` is `awaiting-information`); existing `Task.input` entries SHALL be unchanged — other updates SHALL be rejected. `meta`, `text` and `Task.lastModified` are not compared; the Fulfiller's server sets them."
      },
      {
        "code" : "read",
        "documentation" : "Read a Task by logical id. Allowed if the calling identity is `Task.requester`."
      },
      {
        "code" : "create",
        "documentation" : "Create a Task. Used by the Placer to raise a coordination Task on the Fulfiller. `Task.requester` SHALL be the calling organization and `Task.owner` the Fulfiller's own organization."
      }],
      "versioning" : "versioned-update",
      "updateCreate" : false,
      "conditionalCreate" : false,
      "conditionalUpdate" : false,
      "searchInclude" : ["Task:output-value-reference", "Task:output-value-canonical"],
      "searchParam" : [{
        "name" : "requester",
        "definition" : "http://hl7.org/fhir/SearchParameter/Task-requester",
        "type" : "reference",
        "documentation" : "Search by task requester"
      },
      {
        "name" : "status",
        "definition" : "http://hl7.org/fhir/SearchParameter/Task-status",
        "type" : "token",
        "documentation" : "Search by task status"
      },
      {
        "name" : "_lastUpdated",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-lastUpdated",
        "type" : "date",
        "documentation" : "Search by last modification time; the Placer polls this for Task deltas"
      },
      {
        "name" : "_id",
        "definition" : "http://hl7.org/fhir/SearchParameter/Resource-id",
        "type" : "token",
        "documentation" : "Logical id of this artifact"
      }]
    }]
  }]
}

```
