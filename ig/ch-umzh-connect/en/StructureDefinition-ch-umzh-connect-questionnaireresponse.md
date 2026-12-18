# CH UMZH Connect QuestionnaireResponse - CH UMZH Connect IG (R4) v1.0.0

## Resource Profile: CH UMZH Connect QuestionnaireResponse 

**Usages:**

* Refer to this Profile: [CH UMZH Connect ServiceRequest](StructureDefinition-ch-umzh-connect-servicerequest.md)
* Examples for this Profile: [QuestionnaireResponse/QuestionnaireResponseSmokingStatus](QuestionnaireResponse-QuestionnaireResponseSmokingStatus.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-umzh-connect|current/StructureDefinition/StructureDefinition-ch-umzh-connect-questionnaireresponse.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-umzh-connect-questionnaireresponse.csv), [Excel](../StructureDefinition-ch-umzh-connect-questionnaireresponse.xlsx), [Schematron](../StructureDefinition-ch-umzh-connect-questionnaireresponse.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-umzh-connect-questionnaireresponse",
  "url" : "http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-questionnaireresponse",
  "version" : "1.0.0",
  "name" : "ChUmzhConnectQuestionnaireResponse",
  "title" : "CH UMZH Connect QuestionnaireResponse",
  "status" : "active",
  "date" : "2026-12-18T09:32:44+00:00",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "QuestionnaireResponse authored and hosted by the Placer during a UMZH Connect workflow.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "workflow",
    "uri" : "http://hl7.org/fhir/workflow",
    "name" : "Workflow Pattern"
  },
  {
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "QuestionnaireResponse",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/QuestionnaireResponse",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "QuestionnaireResponse",
      "path" : "QuestionnaireResponse"
    },
    {
      "id" : "QuestionnaireResponse.basedOn",
      "path" : "QuestionnaireResponse.basedOn",
      "short" : "Workflow-root ServiceRequest — authorization anchor (see Security — Context-centric authorization)",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-umzh-connect/StructureDefinition/ch-umzh-connect-servicerequest"]
      }]
    }]
  }
}

```
