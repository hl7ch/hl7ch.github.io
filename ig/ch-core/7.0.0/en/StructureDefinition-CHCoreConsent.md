# CH Core Consent - CH Core (R4) v7.0.0

## Resource Profile: CH Core Consent 

**Warning: the representation of the consent decision is under discussion at HL7 International.**

This profile uses the R5 element `Consent.decision` on FHIR R4 through the cross-version modifierExtension `http://hl7.org/fhir/5.0/StructureDefinition/extension-Consent.decision`. In FHIR R4 the same information can be expressed with `Consent.provision.type` of the root provision. How the two relate is not defined yet and is tracked in [FHIR-59913](https://jira.hl7.org/browse/FHIR-59913), see also the [discussion on chat.fhir.org](https://chat.fhir.org/#narrow/channel/179252-IG-creation/topic/R5.E2.86.92R4.20Consent.20backport.3A.20how.20model.20multiple.20provision.20entries/with/599826297).

Consequences for implementers:

* Applications that only know the FHIR R4 Consent model cannot process these resources and have to reject them because of the modifierExtension.
* Only one provision (exception to the decision) can be expressed, because `Consent.provision` is limited to 0..1 in FHIR R4.
* The representation of `decision` and of the provisions may change in a future version of this implementation guide, depending on the resolution of FHIR-59913. Such a change will be a breaking change.

Feedback is welcome in [CH Core issue #490](https://github.com/hl7ch/ch-core/issues/490).

**Usages:**

* Derived from this Profile: [CH Core General Consent](StructureDefinition-CHCoreGeneralConsent.md)
* Examples for this Profile: [Consent/PatPortalParticipation-accepted](Consent-PatPortalParticipation-accepted.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-core|current/StructureDefinition/StructureDefinition-CHCoreConsent.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-CHCoreConsent.csv), [Excel](../StructureDefinition-CHCoreConsent.xlsx), [Schematron](../StructureDefinition-CHCoreConsent.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "CHCoreConsent",
  "extension" : [{
    "extension" : [{
      "url" : "packageId",
      "valueId" : "hl7.fhir.uv.xver-r5.r4"
    },
    {
      "url" : "version",
      "valueString" : "0.1.0"
    }],
    "url" : "http://hl7.org/fhir/StructureDefinition/package-source"
  }],
  "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreConsent",
  "version" : "7.0.0",
  "name" : "CHCoreConsent",
  "title" : "CH Core Consent",
  "status" : "active",
  "date" : "2026-12-17T20:17:13+00:00",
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
    }]
  }],
  "description" : "Base definition of the Consent resource for use in Swiss specific use cases. Uses the cross-version profile from hl7.fhir.uv.xver-r5.r4 to expose R5 Consent fields (grantor, manager, controller, decision, ...) as extensions on R4 Consent. Warning: the use of the R5 decision extension on R4 is under discussion (FHIR-59913, https://github.com/hl7ch/ch-core/issues/490) and may change in a future version.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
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
    "identity" : "v2",
    "uri" : "http://hl7.org/v2",
    "name" : "HL7 v2 Mapping"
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
  "type" : "Consent",
  "baseDefinition" : "http://hl7.org/fhir/5.0/StructureDefinition/profile-Consent",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Consent",
      "path" : "Consent"
    },
    {
      "id" : "Consent.extension:grantor",
      "path" : "Consent.extension",
      "sliceName" : "grantor"
    },
    {
      "id" : "Consent.extension:grantor.extension",
      "path" : "Consent.extension.extension",
      "max" : "0"
    },
    {
      "id" : "Consent.extension:grantor.value[x]",
      "path" : "Consent.extension.value[x]",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/StructureDefinition/Patient",
        "http://hl7.org/fhir/StructureDefinition/RelatedPerson",
        "http://hl7.org/fhir/StructureDefinition/Organization"]
      }]
    },
    {
      "id" : "Consent.extension:manager",
      "path" : "Consent.extension",
      "sliceName" : "manager"
    },
    {
      "id" : "Consent.extension:manager.extension",
      "path" : "Consent.extension.extension",
      "max" : "0"
    },
    {
      "id" : "Consent.extension:manager.value[x]",
      "path" : "Consent.extension.value[x]",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/StructureDefinition/HealthcareService"]
      }]
    },
    {
      "id" : "Consent.extension:controller",
      "path" : "Consent.extension",
      "sliceName" : "controller"
    },
    {
      "id" : "Consent.extension:controller.extension",
      "path" : "Consent.extension.extension",
      "max" : "0"
    },
    {
      "id" : "Consent.extension:controller.value[x]",
      "path" : "Consent.extension.value[x]",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/StructureDefinition/Organization"]
      }]
    },
    {
      "id" : "Consent.modifierExtension",
      "path" : "Consent.modifierExtension",
      "min" : 1
    },
    {
      "id" : "Consent.modifierExtension:decision",
      "path" : "Consent.modifierExtension",
      "sliceName" : "decision",
      "short" : "deny | permit - default rule, provisions state the exceptions",
      "definition" : "The default decision of the consent (permit or deny). The provisions state the exceptions to this base decision, i.e. what is described in a provision has the opposite decision.",
      "comment" : "The decision must not be interpreted without the provisions. E.g. a decision 'deny' with a provision for a purpose means that the purpose is permitted.",
      "min" : 1
    },
    {
      "id" : "Consent.category",
      "path" : "Consent.category",
      "short" : "Initial classification of consent, used with provision.code to identify consent types",
      "definition" : "Provides the initial classification of the consent. In combination with provision.code, it enables distinct identification of different consent types.",
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.ch/ig/ch-core/ValueSet/ConsentCategoriesVS"
      }
    },
    {
      "id" : "Consent.patient",
      "path" : "Consent.patient",
      "short" : "The patient to whom this consent applies to",
      "min" : 1,
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/StructureDefinition/Patient"]
      }]
    },
    {
      "id" : "Consent.performer",
      "path" : "Consent.performer",
      "short" : "Grantee (Organization). For HealthcareService grantees, use the alternate-reference extension on performer.",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/StructureDefinition/Organization"]
      }]
    },
    {
      "id" : "Consent.provision",
      "path" : "Consent.provision",
      "short" : "Exceptions/Constraints to the base decision",
      "definition" : "An exception to the base decision of this consent: the activities described by the provision have the opposite of the decision of its parent (Consent.decision for the first level).",
      "min" : 1
    },
    {
      "id" : "Consent.provision.code",
      "path" : "Consent.provision.code",
      "short" : "Additional classification of consent, used with category to identify consent types",
      "definition" : "Provides additional classification of the consent. In combination with category, it enables distinct identification of different consent types.",
      "min" : 1,
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.ch/ig/ch-core/ValueSet/ConsentProvisionCodesVS"
      }
    }]
  }
}

```
