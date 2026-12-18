# Resource CH ORF (R4)



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "ch.fhir.ig.ch-orf",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-orf/ImplementationGuide/ch.fhir.ig.ch-orf",
  "version" : "3.0.3",
  "name" : "CH_ORF",
  "title" : "CH ORF (R4)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Order & Referral by Form - Implementation Guide (CH ORF)",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "packageId" : "ch.fhir.ig.ch-orf",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
    "id" : "hl7ext",
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-dependency-comment",
      "valueMarkdown" : "Automatically added as a dependency - all IGs depend on the HL7 Extension Pack"
    }],
    "uri" : "http://hl7.org/fhir/extensions/ImplementationGuide/hl7.fhir.uv.extensions",
    "packageId" : "hl7.fhir.uv.extensions.r4",
    "version" : "5.4.1"
  },
  {
    "id" : "hl7terminology",
    "uri" : "http://terminology.hl7.org/ImplementationGuide/hl7.terminology",
    "packageId" : "hl7.terminology.r4",
    "version" : "7.5.0"
  },
  {
    "id" : "chcore",
    "uri" : "http://fhir.ch/ig/ch-core/ImplementationGuide/ch.fhir.ig.ch-core",
    "packageId" : "ch.fhir.ig.ch-core",
    "version" : "7.0.0"
  },
  {
    "id" : "chterm",
    "uri" : "http://fhir.ch/ig/ch-term/ImplementationGuide/ch.fhir.ig.ch-term",
    "packageId" : "ch.fhir.ig.ch-term",
    "version" : "3.5.x"
  },
  {
    "id" : "sdc",
    "uri" : "http://hl7.org/fhir/uv/sdc/ImplementationGuide/hl7.fhir.uv.sdc",
    "packageId" : "hl7.fhir.uv.sdc",
    "version" : "3.0.0"
  }],
  "definition" : {
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/expansion-parameters",
      "valueReference" : {
        "reference" : "Parameters/expansion-parameters"
      }
    },
    {
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-internal-dependency",
      "valueCode" : "hl7.fhir.uv.tools.r4#1.3.1"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "releaselabel"
      },
      {
        "url" : "value",
        "valueString" : "trial-use"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "copyrightyear"
      },
      {
        "url" : "value",
        "valueString" : "2020+"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "display-warnings"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-expansion-params"
      },
      {
        "url" : "value",
        "valueString" : "../expansion-params.json"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "pin-canonicals"
      },
      {
        "url" : "value",
        "valueString" : "pin-multiples"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "autoload-resources"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "template/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "input/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "input/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "template/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-qa"
      },
      {
        "url" : "value",
        "valueString" : "temp/qa"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-temp"
      },
      {
        "url" : "value",
        "valueString" : "temp/pages"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-output"
      },
      {
        "url" : "value",
        "valueString" : "output"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-suppressed-warnings"
      },
      {
        "url" : "value",
        "valueString" : "input/ignoreWarnings.txt"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-history"
      },
      {
        "url" : "value",
        "valueString" : "http://fhir.ch/ig/ch-orf/history.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-html"
      },
      {
        "url" : "value",
        "valueString" : "template-page.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-md"
      },
      {
        "url" : "value",
        "valueString" : "template-page-md.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-contact"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-context"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-copyright"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-jurisdiction"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-license"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-publisher"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-version"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-wg"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "active-tables"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "fmm-definition"
      },
      {
        "url" : "value",
        "valueString" : "http://hl7.org/fhir/versions.html#maturity"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "propagate-status"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "excludelogbinaryformat"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "tabbed-snapshots"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "i18n-default-lang"
      },
      {
        "url" : "value",
        "valueString" : "en"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    }],
    "grouping" : [{
      "name" : "CH ORF"
    }],
    "resource" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-document.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-document"
      },
      "name" : "CH ORF Document",
      "description" : "Profile to set constraints that specify the CH ORF-conformant presentation of a document. \nThe CH ORF exchange format is defined as a document type corresponding to a Bundle resource.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-composition.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-composition"
      },
      "name" : "CH ORF Composition",
      "description" : "Profile to specify how the generic elements (e.g. patient, author) and the healthcare domain specific elements \nmust be structured in the Composition as the first entry of the document.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-questionnaire.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-questionnaire"
      },
      "name" : "CH ORF Questionnaire",
      "description" : "Profile to define how a CH ORF-conformant Questionnaire resource must be structured. \nThis is independent of the content and content structure of the questionnaire instance itself.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-questionnaireresponse.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-questionnaireresponse"
      },
      "name" : "CH ORF QuestionnaireResponse",
      "description" : "Profile to define how a CH ORF-conformant QuestionnaireResponse resource must be structured. \nThis is independent of the content and content structure of the response items to a specific questionnaire.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-servicerequest.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-servicerequest"
      },
      "name" : "CH ORF ServiceRequest",
      "description" : "Profile to define how the record of a request for service to be performed is represented in the context of an order.\nThis resource is used to share relevant information required to support an CH ORF request from the order placer to the order filler.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-documentreference.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-documentreference"
      },
      "name" : "CH ORF DocumentReference",
      "description" : "Profile to describe how to provide a reference to a document to make it available to a healthcare system.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-coverage.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-coverage"
      },
      "name" : "CH ORF Coverage",
      "description" : "Profile to specify how the coverage is represented. \nThis provides an organization or the individual, which will pay for services requested.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-location.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-location"
      },
      "name" : "CH ORF Location",
      "description" : "Profile to define the details of the location of the appointment.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-appointment.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-appointment"
      },
      "name" : "CH ORF Appointment",
      "description" : "Profile to describe the location and time for the fulfillment of the service request.\nIn this resource, the status of the appointment is defined, patient-oriented instructions are listed here \nand where and when the service request is to be fulfilled.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-encounter.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-encounter"
      },
      "name" : "CH ORF Requested Encounter",
      "description" : "Profile to describe which details are represented at the requested encounter for the fulfillment of the service request. \nThese are, for example, the status of the encounter or the class and the desired accomodation during the encounter.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-consent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-consent"
      },
      "name" : "CH ORF Consent",
      "description" : "Profile to specify if the patient gave an informed consent to this order; in particulars for spitex \nand  transfer to retirement home etc.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-urgentnoficationcontactforthisdocument.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-urgentnoficationcontactforthisdocument"
      },
      "name" : "CH ORF Urgent Notification Contact For This Documet",
      "description" : "An information recipient to notify for urgent matters (e.g. in a radiology service, the radiologist has to be called by phone right away at the time the doucment is received).",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-urgentnoficationcontactfortheresponsetothisdocument.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-urgentnoficationcontactfortheresponsetothisdocument"
      },
      "name" : "CH ORF Urgent Notification Contact For The Response To This Document",
      "description" : "An information recipient to notify for urgent matters about the response. (e.g. in a clinical setting, the referring doctor has to be called by phone right away at the time the images and reports arrive. The Urgent Notification Contact for the Response can be specified already in the request. At the time the response is written, this element shall be populated to the Urgent Notification Contact element in the response.)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-receiver.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-receiver"
      },
      "name" : "CH ORF Receiver",
      "description" : "Person/organization who receives the document",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-copyreceiver.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-copyreceiver"
      },
      "name" : "CH ORF Copy Receiver",
      "description" : "Receiver of the copy of this order and the results therefrom",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-locationandtime.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-locationandtime"
      },
      "name" : "CH ORF Location and Time",
      "description" : "Location and Time of ServiceRequest Fulfillment.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-requestedencounterdetails.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-requestedencounterdetails"
      },
      "name" : "CH ORF Requested Encounter Details",
      "description" : "Requested Encounter Details for ServiceRequest Fulfillment.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-desiredaccommodation.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-desiredaccommodation"
      },
      "name" : "CH ORF Desired Accommodation",
      "description" : "Desired Accommodation during the Requested Encounter.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-episodeofcare.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-episodeofcare"
      },
      "name" : "CH ORF Episode of Care",
      "description" : "Profile to document the antecedent episode of  care e.g hospitalisation in case of care transfer between instituitons e.g. hospitals, rehab. clinics, retirement homes etc.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-antecedentepisodeofcare.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-antecedentepisodeofcare"
      },
      "name" : "CH ORF Antecedent Episode of Care",
      "description" : "Documentation of the antecedent episode  of care e.g hospitalisation in case of care transfer between instituitons e.g. hospitals, rehab. clinics, retirement homes etc.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-precedentdocument.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-precedentdocument"
      },
      "name" : "CH ORF Precedent Document",
      "description" : "Identifier of the document which precedes this document in a thread.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-patientconsent.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-patientconsent"
      },
      "name" : "CH ORF Patient Consent",
      "description" : "Patient Consent to this Order",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-consentcode.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-consentcode"
      },
      "name" : "CH ORF Consent Code",
      "description" : "Consent Code",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-consentnote.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-consentnote"
      },
      "name" : "CH ORF Consent Note",
      "description" : "Consent Note",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureDefinition-ch-orf-initiator.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/ch-orf-initiator"
      },
      "name" : "CH ORF Initiator",
      "description" : "Initiator and his realtion to the patient",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-coverageidentifiertype.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-coverageidentifiertype"
      },
      "name" : "Coverage Identifier Type",
      "description" : "Value Set for CH ORF Coverage Identifier Type",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-appointmentstatus.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-appointmentstatus"
      },
      "name" : "Appointment Status",
      "description" : "Value Set for CH ORF Appointment Status",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-encounterclass.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-encounterclass"
      },
      "name" : "Encounter Class",
      "description" : "Value Set for CH ORF Encounter Class",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-desiredaccommodation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-desiredaccommodation"
      },
      "name" : "Desired Accommodation",
      "description" : "Value Set for CH ORF Desired Accomodation",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-personalrelation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-personalrelation"
      },
      "name" : "Personal Relation",
      "description" : "Value Set for Personal Relation",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-legalrelation.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-legalrelation"
      },
      "name" : "Legal Relation",
      "description" : "Value Set for Legal Relation",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ValueSet-ch-orf-vs-consentstatus.html"
      }],
      "reference" : {
        "reference" : "ValueSet/ch-orf-vs-consentstatus"
      },
      "name" : "Consent Status",
      "description" : "Value Set for CH ORF Consent Status",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-orf-cs-coverageidentifiertype.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-orf-cs-coverageidentifiertype"
      },
      "name" : "Coverage Identifier Type CodeSystem",
      "description" : "Code System for CH ORF Coverage Identifier Type",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "CodeSystem-ch-orf-cs-consentstatus.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/ch-orf-cs-consentstatus"
      },
      "name" : "Consent Status CodeSystem",
      "description" : "Value Set for CH ORF Consent Status",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureMap"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "StructureMap-OrfQrToBundle.html"
      }],
      "reference" : {
        "reference" : "StructureMap/OrfQrToBundle"
      },
      "name" : "Map ORF",
      "description" : "Mapping ORF QuestionnaireResponse to Bundle",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-bundle-order-referral-form.html"
      }],
      "reference" : {
        "reference" : "Bundle/bundle-order-referral-form"
      },
      "name" : "Bundle Order-Referral-Form",
      "description" : "Example for Bundle",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-spitex-order.html"
      }],
      "reference" : {
        "reference" : "Composition/spitex-order"
      },
      "name" : "Composition Spitex-Order",
      "description" : "Example for Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-radiology-order.html"
      }],
      "reference" : {
        "reference" : "Bundle/radiology-order"
      },
      "name" : "Radiology Order",
      "description" : "Example for Bundle",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Bundle"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Bundle-external-diagnostics-order.html"
      }],
      "reference" : {
        "reference" : "Bundle/external-diagnostics-order"
      },
      "name" : "Order External Diagnostics",
      "description" : "Example for Bundle",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-document"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Composition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Composition-comp-order-referral-form.html"
      }],
      "reference" : {
        "reference" : "Composition/comp-order-referral-form"
      },
      "name" : "Composition Order-Referral-Form",
      "description" : "Example for Composition",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-composition"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-sdc-modular-issue126.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/sdc-modular-issue126"
      },
      "name" : "SDCModularQuestionnaireExampleForIssue126",
      "description" : "SDC Modular Questionnaire Example for Issue 126",
      "exampleCanonical" : "http://hl7.org/fhir/uv/sdc/StructureDefinition/sdc-questionnaire-modular"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-order-referral-form.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/order-referral-form"
      },
      "name" : "Questionnaire Order-Referral-Form",
      "description" : "Example for Questionnaire",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-questionnaire"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-order-referral-form-modular.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/order-referral-form-modular"
      },
      "name" : "Questionnaire Order-Referral-Form (Modular version)",
      "description" : "Example for Questionnaire (Modular version)",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-questionnaire"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-familydoctor.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-familydoctor"
      },
      "name" : "Module Questionnaire Familydoctor",
      "description" : "Subquestionnaire familyDoctor"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-address.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-address"
      },
      "name" : "Module Questionnaire Address",
      "description" : "Subquestionnaire address"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-order.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-order"
      },
      "name" : "Module Questionnaire Order",
      "description" : "Subquestionnaire order"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-receiver.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-receiver"
      },
      "name" : "Module Questionnaire Receiver",
      "description" : "Subquestionnaire receiver"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-patient.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-patient"
      },
      "name" : "Module Questionnaire Patient",
      "description" : "Subquestionnaire patient"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-requestedencounter.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-requestedencounter"
      },
      "name" : "Module Questionnaire Requested Encounter",
      "description" : "Subquestionnaire requestedEncounter"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-coverage.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-coverage"
      },
      "name" : "Module Questionnaire Coverage",
      "description" : "Subquestionnaire coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-sender.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-sender"
      },
      "name" : "Module Questionnaire Sender",
      "description" : "Subquestionnaire sender"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-receivercopy.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-receivercopy"
      },
      "name" : "Module Questionnaire Receiver Copy",
      "description" : "Subquestionnaire receiverCopy"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-appointment.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-appointment"
      },
      "name" : "Module Questionnaire Appointment",
      "description" : "Subquestionnaire appointment"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-practitioner-nametel.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-practitioner-nametel"
      },
      "name" : "Module Questionnaire Practitioner Name Tel",
      "description" : "Subquestionnaire Practitioner with Name and Telecom"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-initiator.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-initiator"
      },
      "name" : "Module Questionnaire Initiator",
      "description" : "Subquestionnaire initiator"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Questionnaire"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Questionnaire-ch-orf-module-consent.html"
      }],
      "reference" : {
        "reference" : "Questionnaire/ch-orf-module-consent"
      },
      "name" : "Module Questionnaire Consent",
      "description" : "Subquestionnaire consent"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-qr-order-referral-form.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/qr-order-referral-form"
      },
      "name" : "QuestionnaireResponse Medical Referral",
      "description" : "Example for QuestionnaireResponse",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-questionnaireresponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-qr-radiology-order.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/qr-radiology-order"
      },
      "name" : "QuestionnaireResponse Radiology Order",
      "description" : "Example for QuestionnaireResponse",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-questionnaireresponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "QuestionnaireResponse-qr-external-diagnostics-order.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/qr-external-diagnostics-order"
      },
      "name" : "QuestionnaireResponse External Diagnostics Order",
      "description" : "Example for QuestionnaireResponse",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-questionnaireresponse"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ServiceRequest-sr-order-referral-form.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/sr-order-referral-form"
      },
      "name" : "ServiceRequest Order-Referral-Form",
      "description" : "Example for ServiceRequest",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-servicerequest"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "DocumentReference-DocRef.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/DocRef"
      },
      "name" : "DocumentReference",
      "description" : "Example for DocumentReference",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-documentreference"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-NotificationContactSabineMeier.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/NotificationContactSabineMeier"
      },
      "name" : "Notification Contact Sabine Meier (PractitionerRole)",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-SabineMeierPraxisSeeblick.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/SabineMeierPraxisSeeblick"
      },
      "name" : "Sabine Meier @ Praxis Seeblick",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-StabiloBossPraxisSeeblick.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/StabiloBossPraxisSeeblick"
      },
      "name" : "Stabilo Boss @ Praxis Seeblick",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-HansRoentgenKantonsspital.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/HansRoentgenKantonsspital"
      },
      "name" : "Hans Röntgen @ Kantonsspital",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-ChOrfPractitionerRoleSPitex.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/ChOrfPractitionerRoleSPitex"
      },
      "name" : "Spitex",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-NotificationContactHansRoentgen.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/NotificationContactHansRoentgen"
      },
      "name" : "Notification Contact Hans Röntgen (PractitionerRole)",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-CopyReceiverSabineMeierPraxisSeeblick.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/CopyReceiverSabineMeierPraxisSeeblick"
      },
      "name" : "Copy Receiver Sabine Meier @ Praxis Seeblick",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-PraxisSeeblick.html"
      }],
      "reference" : {
        "reference" : "Organization/PraxisSeeblick"
      },
      "name" : "Praxis Seeblick",
      "description" : "Example for Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-CopyReceiverPraxisSeeblick.html"
      }],
      "reference" : {
        "reference" : "Organization/CopyReceiverPraxisSeeblick"
      },
      "name" : "Copy Receiver Praxis Seeblick",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-Kantonsspital.html"
      }],
      "reference" : {
        "reference" : "Organization/Kantonsspital"
      },
      "name" : "Kantonsspital",
      "description" : "Example for Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-SabineMeier.html"
      }],
      "reference" : {
        "reference" : "Practitioner/SabineMeier"
      },
      "name" : "Sabine Meier",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-CopyReceiverSabineMeier.html"
      }],
      "reference" : {
        "reference" : "Practitioner/CopyReceiverSabineMeier"
      },
      "name" : "Copy Receiver Sabine Meier",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-NotificationContactSabineMeier.html"
      }],
      "reference" : {
        "reference" : "Practitioner/NotificationContactSabineMeier"
      },
      "name" : "Notification Contact Sabine Meier",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-StabiloBoss.html"
      }],
      "reference" : {
        "reference" : "Practitioner/StabiloBoss"
      },
      "name" : "Stabilo Boss",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-HansRoentgen.html"
      }],
      "reference" : {
        "reference" : "Practitioner/HansRoentgen"
      },
      "name" : "Hans Röntgen",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-NotificationContactHansRoentgen.html"
      }],
      "reference" : {
        "reference" : "Practitioner/NotificationContactHansRoentgen"
      },
      "name" : "Notification Contact Hans Röntgen",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-ErikaMusterfrau.html"
      }],
      "reference" : {
        "reference" : "Patient/ErikaMusterfrau"
      },
      "name" : "Erika Musterfrau",
      "description" : "Example for Patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageMusterfrau.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageMusterfrau"
      },
      "name" : "Coverage KVG",
      "description" : "Example for Coverage",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageSelfPatient.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageSelfPatient"
      },
      "name" : "Coverage Self (Patient)",
      "description" : "Example for Coverage",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Coverage-CoverageSelfRelatedPerson.html"
      }],
      "reference" : {
        "reference" : "Coverage/CoverageSelfRelatedPerson"
      },
      "name" : "Coverage Self (RelatedPerson)",
      "description" : "Example for Coverage",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-coverage"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Encounter-EncounterMusterfrau.html"
      }],
      "reference" : {
        "reference" : "Encounter/EncounterMusterfrau"
      },
      "name" : "Encounter Emergency",
      "description" : "Example for Encounter",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-AppointmentPending.html"
      }],
      "reference" : {
        "reference" : "Appointment/AppointmentPending"
      },
      "name" : "Appointment Pending",
      "description" : "Example for Appointment with status=pending",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-appointment"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-AppointmentBooked.html"
      }],
      "reference" : {
        "reference" : "Appointment/AppointmentBooked"
      },
      "name" : "Appointment Booked",
      "description" : "Example for Appointment with status=booked",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-appointment"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Appointment"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Appointment-AppointmentProposed.html"
      }],
      "reference" : {
        "reference" : "Appointment/AppointmentProposed"
      },
      "name" : "Appointment Proposed",
      "description" : "Example for Appointment with status=proposed",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-appointment"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Location-LocationOfAppointment.html"
      }],
      "reference" : {
        "reference" : "Location/LocationOfAppointment"
      },
      "name" : "Location of Appointment",
      "description" : "Example for Location",
      "exampleCanonical" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-location"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Patient-SUfferer.html"
      }],
      "reference" : {
        "reference" : "Patient/SUfferer"
      },
      "name" : "Susanna Ufferer",
      "description" : "Example for Patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "RelatedPerson-ChOrfRelatedPersonMUfferer.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/ChOrfRelatedPersonMUfferer"
      },
      "name" : "Max Ufferer",
      "description" : "Example for Related Person (Husband of Susanna Ufferer)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "EpisodeOfCare"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "EpisodeOfCare-ChOrfEpisodeOfCareSUfferer.html"
      }],
      "reference" : {
        "reference" : "EpisodeOfCare/ChOrfEpisodeOfCareSUfferer"
      },
      "name" : "Eisode of Care",
      "description" : "Example for Discharge Date in EpisodeOfCare",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Consent-ChOrfConsentSUfferer.html"
      }],
      "reference" : {
        "reference" : "Consent/ChOrfConsentSUfferer"
      },
      "name" : "Consent",
      "description" : "Example for Consent",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Organization-OrganizationSpitalTrubschachen.html"
      }],
      "reference" : {
        "reference" : "Organization/OrganizationSpitalTrubschachen"
      },
      "name" : "Spital Trubschachen",
      "description" : "Example for Organization",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "PractitionerRole"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "PractitionerRole-ChOrfPractitionerRoleFAmily.html"
      }],
      "reference" : {
        "reference" : "PractitionerRole/ChOrfPractitionerRoleFAmily"
      },
      "name" : "Florence Amily @ Praxis Allzeitbereit",
      "description" : "Example for PractitionerRole",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ChOrfPractitionerSPitex.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ChOrfPractitionerSPitex"
      },
      "name" : "Samuel Pitex",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ChCorePractitionerTRub.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ChCorePractitionerTRub"
      },
      "name" : "Thomas Rub",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "Practitioner-ChOrfPractitionerFAmily.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ChOrfPractitionerFAmily"
      },
      "name" : "Florence Amily",
      "description" : "Example for Practitioner",
      "exampleBoolean" : true
    }],
    "page" : {
      "nameUrl" : "toc.html",
      "title" : "Table of Contents",
      "generation" : "html",
      "page" : [{
        "nameUrl" : "index.html",
        "title" : "Home",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-english.html",
        "title" : "Use Cases",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-german.html",
        "title" : "Anwendungsfälle",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "usecase-french.html",
        "title" : "Cas d'application",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "questionnaire-form.html",
        "title" : "Questionnaire Order-Referral-Form",
        "generation" : "html"
      },
      {
        "nameUrl" : "modular-form.html",
        "title" : "Modular Form",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "form-population.html",
        "title" : "Form Population",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "form-data-extraction.html",
        "title" : "Form Data Extraction",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "document.html",
        "title" : "Document",
        "generation" : "markdown"
      },
      {
        "nameUrl" : "profiles.html",
        "title" : "Profiles",
        "generation" : "html"
      },
      {
        "nameUrl" : "extensions.html",
        "title" : "Extensions",
        "generation" : "html"
      },
      {
        "nameUrl" : "terminology.html",
        "title" : "Terminology",
        "generation" : "html"
      },
      {
        "nameUrl" : "changelog.html",
        "title" : "Changelog",
        "generation" : "markdown"
      }]
    },
    "parameter" : [{
      "code" : "path-pages",
      "value" : "pages"
    },
    {
      "code" : "path-resource",
      "value" : "input/capabilities"
    },
    {
      "code" : "path-resource",
      "value" : "input/examples"
    },
    {
      "code" : "path-resource",
      "value" : "input/extensions"
    },
    {
      "code" : "path-resource",
      "value" : "input/models"
    },
    {
      "code" : "path-resource",
      "value" : "input/operations"
    },
    {
      "code" : "path-resource",
      "value" : "input/profiles"
    },
    {
      "code" : "path-resource",
      "value" : "input/resources"
    },
    {
      "code" : "path-resource",
      "value" : "input/vocabulary"
    },
    {
      "code" : "path-resource",
      "value" : "input/maps"
    },
    {
      "code" : "path-resource",
      "value" : "input/testing"
    },
    {
      "code" : "path-resource",
      "value" : "input/history"
    },
    {
      "code" : "path-resource",
      "value" : "fsh-generated/resources"
    },
    {
      "code" : "path-pages",
      "value" : "input/assets"
    },
    {
      "code" : "path-pages",
      "value" : "input/images"
    },
    {
      "code" : "path-tx-cache",
      "value" : "input-cache/txcache"
    }]
  }
}

```
