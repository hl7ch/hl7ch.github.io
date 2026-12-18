# CH VACD FHIR API CapabilityStatement for server - CH VACD (R4) v7.0.0

## CapabilityStatement: CH VACD FHIR API CapabilityStatement for server 

### Scope and Usage

This CapabilityStatement describes the resources and operations that a FHIR server in a vaccination context should support. Systems that only exchange documents as described in this implementation guide are not required to implement this functionality.

### Out of Scope

This CapabilityStatement does not cover clinical decision support functionality. The only supported option is exporting a CH VACD Immunization Recommendation Request message via the `Patient/[id]/$export-document` operation. A `$process-message` operation is not described in this context.

Managing ImmunizationRecommendation resources is also out of scope. An immunization recommendation is a snapshot of the situation at a specific point in time, so it should be requested and processed immediately within a workflow between the patient and their general practitioner rather than stored and managed on a server.

 [Raw OpenAPI-Swagger Definition file](../ch-vacd-api-capstmt-srv.openapi.json) | [Download](../ch-vacd-api-capstmt-srv.openapi.json) 



## Resource Content

```json
{
  "resourceType" : "CapabilityStatement",
  "id" : "ch-vacd-api-capstmt-srv",
  "url" : "http://fhir.ch/ig/ch-vacd/CapabilityStatement/ch-vacd-api-capstmt-srv",
  "version" : "7.0.0",
  "name" : "CHVACDApiCapabilityStatementServer",
  "title" : "CH VACD FHIR API CapabilityStatement for server",
  "status" : "active",
  "date" : "2026-10-20T00:00:00.000+01:00",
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
  "description" : "CapabilityStatement for CH VACD API (server).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "kind" : "requirements",
  "fhirVersion" : "4.0.1",
  "format" : ["application/fhir+xml", "application/fhir+json"],
  "rest" : [{
    "mode" : "server",
    "documentation" : "The server will handle all resources and also complete vaccination documents",
    "security" : {
      "description" : "Vaccination data is sensitive personal health data. A system implementing this CapabilityStatement is responsible for protecting it in accordance with the applicable legal requirements (e.g., the Swiss Federal Act on Data Protection) and the security policies of the environment in which it is deployed.\n\nThis implementation guide does not define a specific security mechanism. Implementers should at least address the following aspects:\n\n- **Transport security:** All communication should be encrypted using TLS.\n- **Authentication:** Users and client systems must be reliably identified before accessing the API, e.g., using OAuth 2.0 and OpenID Connect, or the [SMART App Launch](https://hl7.org/fhir/smart-app-launch/) framework.\n- **Authorization:** Access should be limited to the data a user or client is entitled to see, for example, restricting a patient app to the patient's own data.\n- **Consent:** Patient consent and access policies must be respected when data is read or shared.\n- **Audit logging:** Access to and changes of data should be logged in a traceable way, e.g., using [AuditEvent](https://hl7.org/fhir/R4/auditevent.html) resources.\n\nIf the API is used within the Swiss EPR, the security requirements of the EPR apply.\n\nFor further guidance, see [FHIR Security](https://hl7.org/fhir/R4/security.html)."
    },
    "resource" : [{
      "type" : "Bundle",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-document",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-document-epr",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"],
      "documentation" : "Submitting a complete document Bundle (Immunization Administration or Vaccination Record profile) in a create operation triggers processing of all entries in the document.\nEntries that are not yet known to the system are created, and entries that already exist are updated.",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Bundle resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "read",
        "documentation" : "Read a Bundle resource by id."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "search-type",
        "documentation" : "Search for Bundle resources."
      }],
      "searchParam" : [{
        "name" : "composition",
        "type" : "reference",
        "documentation" : "The first resource in the bundle, if the bundle type is \\\"document\\\" - is a composition, and this parameter provides access to search its contents."
      },
      {
        "name" : "type",
        "type" : "token",
        "documentation" : "The kind of bundle; use document to search for document bundles."
      }]
    },
    {
      "type" : "Composition",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-composition",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-composition-epr",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"],
      "documentation" : "Creating a composition and using the operation $document may be usefull to export e.g. an immunization administration document containing the last changes made for the referenced patient.\"",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Composition resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Composition resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "read",
        "documentation" : "Read a Composition resource by id."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "search-type",
        "documentation" : "Search for Composition resources."
      }],
      "searchParam" : [{
        "name" : "patient",
        "type" : "reference",
        "documentation" : "Who and/or what the composition is about"
      }],
      "operation" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "document",
        "definition" : "http://hl7.org/fhir/OperationDefinition/Composition-document",
        "documentation" : "Generate export document according to the composition"
      }]
    },
    {
      "type" : "Patient",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient-epr"],
      "documentation" : "The patient vaccination and immunization information will be exchanged for.",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Patient resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Patient resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Patient resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Patient resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "name",
        "type" : "string",
        "documentation" : "A server defined search that may match any of the string fields in the HumanName, including family, give, prefix, suffix, suffix, and/or text"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "family",
        "type" : "string",
        "documentation" : "A portion of the family name of the patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "given",
        "type" : "string",
        "documentation" : "A portion of the given name of the patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "birthdate",
        "type" : "date",
        "documentation" : "The patient's date of birth"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "gender",
        "type" : "token",
        "documentation" : "Gender of the patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "A patient identifier"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "address",
        "type" : "string",
        "documentation" : "A server defined search that may match any of the string fields in the Address, including line, city, district, state, country, postalCode, and/or text"
      }],
      "operation" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHOULD"
        }],
        "name" : "export-document",
        "definition" : "http://fhir.ch/ig/ch-vacd/OperationDefinition/ch-vacd-patient-export-operation",
        "documentation" : "Generate export document according to the selected export type"
      }]
    },
    {
      "type" : "RelatedPerson",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-relatedperson",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a RelatedPerson resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing RelatedPerson resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "read",
        "documentation" : "Read a RelatedPerson resource by id."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "search-type",
        "documentation" : "Search for RelatedPerson resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHALL"
        }],
        "name" : "patient",
        "type" : "reference",
        "documentation" : "The patient this related person is related to"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "name",
        "type" : "string",
        "documentation" : "A server defined search that may match any of the string fields in the HumanName, including family, give, prefix, suffix, suffix, and/or text"
      }]
    },
    {
      "type" : "PractitionerRole",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole-epr"],
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a PractitionerRole resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing PractitionerRole resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a PractitionerRole resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for PractitionerRole resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "practitioner",
        "type" : "reference",
        "documentation" : "The practitioner this role is associated with"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "organization",
        "type" : "reference",
        "documentation" : "The organization this role is associated with"
      }]
    },
    {
      "type" : "Practitioner",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner-epr"],
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Practitioner resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Practitioner resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Practitioner resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Practitioner resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "name",
        "type" : "string",
        "documentation" : "A server defined search that may match any of the string fields in the HumanName, including family, give, prefix, suffix, suffix, and/or text"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "family",
        "type" : "string",
        "documentation" : "A portion of the family name"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "given",
        "type" : "string",
        "documentation" : "A portion of the given name of the patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "A patient identifier"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "address",
        "type" : "string",
        "documentation" : "A server defined search that may match any of the string fields in the Address, including line, city, district, state, country, postalCode, and/or text"
      }]
    },
    {
      "type" : "Organization",
      "profile" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization",
      "supportedProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization-epr"],
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create an Organization resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Organization resource."
      },
      {
        "code" : "read",
        "documentation" : "Read an Organization resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Organization resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "name",
        "type" : "string",
        "documentation" : "A portion of the organization's name or alias"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Any identifier for the Organization."
      }]
    },
    {
      "type" : "Immunization",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-immunization",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create an Immunization resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Immunization resource."
      },
      {
        "code" : "read",
        "documentation" : "Read an Immunization resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Immunization resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHALL"
        }],
        "name" : "patient",
        "type" : "reference",
        "documentation" : "The patient for the vaccination record"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "vaccine-code",
        "type" : "token",
        "documentation" : "Vaccine Product Administered"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "target-disease",
        "type" : "token",
        "documentation" : "The target disease the dose is being administered against"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "date",
        "type" : "date",
        "documentation" : "Vaccination (non)-Administration Date"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Any identifier for the Immunization."
      }]
    },
    {
      "type" : "AllergyIntolerance",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create an AllergyIntolerance resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing AllergyIntolerance resource."
      },
      {
        "code" : "read",
        "documentation" : "Read an AllergyIntolerance resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for AllergyIntolerance resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHALL"
        }],
        "name" : "patient",
        "type" : "reference",
        "documentation" : "Who the sensitivity is for"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "code",
        "type" : "token",
        "documentation" : "Code that identifies the allergy or intolerance"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Any identifier for the AllergyIntolerance."
      }]
    },
    {
      "type" : "Condition",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-condition",
      "supportedProfile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-basic-immunization",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medical-problems",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-pastillnesses",
      "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-information"],
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Condition resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Condition resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Condition resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Condition resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHALL"
        }],
        "name" : "patient",
        "type" : "reference",
        "documentation" : "The patient for the vaccination record"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "code",
        "type" : "token",
        "documentation" : "Code for the condition"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Any identifier for the Condition."
      }]
    },
    {
      "type" : "Observation",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-laboratory-serology",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create an Observation resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Observation resource."
      },
      {
        "code" : "read",
        "documentation" : "Read an Observation resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Observation resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "SHALL"
        }],
        "name" : "patient",
        "type" : "reference",
        "documentation" : "The patient for the vaccination record"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "code",
        "type" : "token",
        "documentation" : "The code of the observation type"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Any identifier for the Observation."
      }]
    },
    {
      "type" : "Medication",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-medication-for-immunization",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Medication resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Medication resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Medication resource by id."
      },
      {
        "code" : "search-type",
        "documentation" : "Search for Medication resources."
      }],
      "searchInclude" : ["*"],
      "searchParam" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "code",
        "type" : "token",
        "documentation" : "Returns medications for a specific code"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "name" : "identifier",
        "type" : "token",
        "documentation" : "Returns medications with this external identifier"
      }]
    },
    {
      "type" : "Location",
      "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-location",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Location resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Location resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Location resource by id."
      }]
    },
    {
      "type" : "Binary",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Binary resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Binary resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Binary resource by id."
      }]
    },
    {
      "type" : "Device",
      "interaction" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "create",
        "documentation" : "Create a Device resource."
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
          "valueCode" : "MAY"
        }],
        "code" : "update",
        "documentation" : "Update an existing Device resource."
      },
      {
        "code" : "read",
        "documentation" : "Read a Device resource by id."
      }]
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
        "valueCode" : "SHOULD-NOT"
      }],
      "type" : "ImmunizationRecommendation",
      "documentation" : "Support for ImmunizationRecommendation should not be added.\nRecommendations are based on the information available at a specific point in time. They can become outdated when new information is added or when the rules on which they are based change.\nIf support is nevertheless added, workflows and processes must be implemented to update or remove obsolete recommendations."
    },
    {
      "type" : "OperationDefinition",
      "profile" : "http://hl7.org/fhir/StructureDefinition/OperationDefinition",
      "interaction" : [{
        "code" : "read",
        "documentation" : "Read an OperationDefinition resource by id."
      }],
      "searchInclude" : ["*"]
    }],
    "interaction" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
        "valueCode" : "MAY"
      }],
      "code" : "transaction",
      "documentation" : "Create/update resources as Batch or Transaction"
    }]
  }],
  "document" : [{
    "mode" : "producer",
    "documentation" : "The system produces",
    "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
  },
  {
    "extension" : [{
      "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
      "valueCode" : "MAY"
    }],
    "mode" : "consumer",
    "documentation" : "The system consumes",
    "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record"
  },
  {
    "extension" : [{
      "url" : "http://hl7.org/fhir/StructureDefinition/capabilitystatement-expectation",
      "valueCode" : "MAY"
    }],
    "mode" : "consumer",
    "documentation" : "The system consumes",
    "profile" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-immunization-administration"
  }]
}

```
