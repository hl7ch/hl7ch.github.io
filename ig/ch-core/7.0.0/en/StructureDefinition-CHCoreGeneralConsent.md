# CH Core General Consent - CH Core (R4) v7.0.0

## Resource Profile: CH Core General Consent 

**Warning: the representation of the consent decision is under discussion at HL7 International.**

This profile uses the R5 element `Consent.decision` on FHIR R4 through the cross-version modifierExtension `http://hl7.org/fhir/5.0/StructureDefinition/extension-Consent.decision`. In FHIR R4 the same information can be expressed with `Consent.provision.type` of the root provision. How the two relate is not defined yet and is tracked in [FHIR-59913](https://jira.hl7.org/browse/FHIR-59913), see also the [discussion on chat.fhir.org](https://chat.fhir.org/#narrow/channel/179252-IG-creation/topic/R5.E2.86.92R4.20Consent.20backport.3A.20how.20model.20multiple.20provision.20entries/with/599826297).

Consequences for implementers:

* Applications that only know the FHIR R4 Consent model cannot process these resources and have to reject them because of the modifierExtension.
* Only one provision (exception to the decision) can be expressed, because `Consent.provision` is limited to 0..1 in FHIR R4.
* The representation of `decision` and of the provisions may change in a future version of this implementation guide, depending on the resolution of FHIR-59913. Such a change will be a breaking change.

Feedback is welcome in [CH Core issue #490](https://github.com/hl7ch/ch-core/issues/490).

### How to read decision and provision

The CH Core General Consent follows the [R5 Consent](https://hl7.org/fhir/R5/consent.html) model, represented in R4 with [cross-version extensions](https://hl7.org/fhir/uv/xver/). In this model the `decision` (R4: `Consent.modifierExtension:decision`) is **not** the answer of the patient. It is the **default** rule, and each `provision` is an **exception** to that default:

> The default decision of the consent is stated by the decision attribute (permit or deny) and provisions state the exceptions to the base decision.

Because `Consent.provision` (with `code` = `GC` and `purpose` = `HRESCH`) is mandatory in this profile, the provision always describes the activity of the General Consent: the further use of health-related data and samples for research. The answer of the patient (or legal representative) is therefore always the **opposite** of `decision`:

| | | | | |
| :--- | :--- | :--- | :--- | :--- |
| GC accepted | `active` | `deny` | deny by default, except research (HRESCH) which is**permitted** | [GC-accepted](Consent-GC-accepted.md) |
| GC denied | `active` | `permit` | permit by default, except research (HRESCH) which is**denied** | [GC-denied](Consent-GC-denied.md) |
| GC withdrawn / canceled | `inactive` | as recorded | the consent no longer applies |   |
| unknown (no GC recorded yet) |   |   | no Consent resource exists |   |

**Do not interpret `decision` on its own.** A receiver must always evaluate `decision` together with the provision: a `decision` of `deny` means that the General Consent has been **accepted**, a `decision` of `permit` means that it has been **denied**.

The default rule (`decision`) applies only within the context of the Consent, i.e. its `scope` (`research`) and its `policy` (the [Unimedsuisse Generalkonsent](https://www.unimedsuisse.ch/de/projekte/generalkonsent)). The default `permit` of a denied General Consent does therefore not grant any permission outside the General Consent and must not be read as a consent to other activities. Other consents (e.g. for a specific research project) have to be recorded in separate Consent resources.

**Usages:**

* Examples for this Profile: [Consent/GC-accepted](Consent-GC-accepted.md) and [Consent/GC-denied](Consent-GC-denied.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-core|current/StructureDefinition/StructureDefinition-CHCoreGeneralConsent.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-CHCoreGeneralConsent.csv), [Excel](../StructureDefinition-CHCoreGeneralConsent.xlsx), [Schematron](../StructureDefinition-CHCoreGeneralConsent.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "CHCoreGeneralConsent",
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
  "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreGeneralConsent",
  "version" : "7.0.0",
  "name" : "CHCoreGeneralConsent",
  "title" : "CH Core General Consent",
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
  "description" : "Specialization of CHCoreConsent for the Unimedsuisse Generalkonsent (GC). Warning: the use of the R5 decision extension on R4 is under discussion (FHIR-59913, https://github.com/hl7ch/ch-core/issues/490) and may change in a future version.",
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
  "baseDefinition" : "http://fhir.ch/ig/ch-core/StructureDefinition/CHCoreConsent",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Consent",
      "path" : "Consent"
    },
    {
      "id" : "Consent.modifierExtension:decision",
      "path" : "Consent.modifierExtension",
      "sliceName" : "decision",
      "short" : "deny = GC accepted | permit = GC denied (provision states the exception)",
      "definition" : "Default rule of the General Consent. The mandatory provision (GC, HRESCH) states the exception: decision 'deny' means research is permitted (GC accepted), decision 'permit' means research is denied (GC denied).",
      "comment" : "The decision must not be interpreted without the provision, it is the opposite of the answer of the patient. The default rule applies only within the scope (research) and policy (Unimedsuisse Generalkonsent) of this Consent."
    },
    {
      "id" : "Consent.status",
      "path" : "Consent.status",
      "short" : "active | inactive (GC-specific subset of ConsentState)",
      "definition" : "active = GC granted/rejected; inactive = GC withdrawn/canceled. The absence of a Consent resource corresponds to the state 'unknown' (no GC recorded yet).",
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.ch/ig/ch-core/ValueSet/CHCoreGeneralConsentStateVS"
      }
    },
    {
      "id" : "Consent.scope",
      "path" : "Consent.scope",
      "patternCodeableConcept" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/consentscope",
          "code" : "research"
        }]
      }
    },
    {
      "id" : "Consent.dateTime",
      "path" : "Consent.dateTime",
      "short" : "Date the consent entry was made (mandatory)",
      "definition" : "Represents the date when the entry to the system was made. Mandatory in the GC context.",
      "min" : 1
    },
    {
      "id" : "Consent.performer",
      "path" : "Consent.performer",
      "short" : "Grantee (Organization). HealthcareService grantees are NOT allowed in this profile."
    },
    {
      "id" : "Consent.performer.extension:grantee",
      "path" : "Consent.performer.extension",
      "sliceName" : "grantee",
      "short" : "Forbidden: HealthcareService as grantee is excluded in the CH Core General Consent.",
      "max" : "0"
    },
    {
      "id" : "Consent.policy",
      "path" : "Consent.policy",
      "short" : "Backing policy (Unimedsuisse Generalkonsent)",
      "min" : 1,
      "max" : "1"
    },
    {
      "id" : "Consent.policy.uri",
      "path" : "Consent.policy.uri",
      "min" : 1,
      "patternUri" : "https://www.unimedsuisse.ch/de/projekte/generalkonsent"
    },
    {
      "id" : "Consent.provision.purpose",
      "path" : "Consent.provision.purpose",
      "short" : "Context of activities covered by this provision (must be HRESCH)",
      "definition" : "Purpose of use is fixed to HRESCH in the Unimedsuisse Generalkonsent.",
      "min" : 1
    },
    {
      "id" : "Consent.provision.purpose.system",
      "path" : "Consent.provision.purpose.system",
      "min" : 1,
      "patternUri" : "http://terminology.hl7.org/CodeSystem/v3-ActReason"
    },
    {
      "id" : "Consent.provision.purpose.code",
      "path" : "Consent.provision.purpose.code",
      "min" : 1,
      "patternCode" : "HRESCH"
    }]
  }
}

```
