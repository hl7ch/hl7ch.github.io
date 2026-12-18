# CH EMS Extension: Performer Qualification - CH EMS (R4) v2.0.1

## Extension: CH EMS Extension: Performer Qualification 

**Context of Use**

**Usage info**

**Usages:**

* Use this Extension: [CH EMS Procedure: Pretreatment](StructureDefinition-ch-ems-procedure-pretreatment.md)
* Examples for this Extension: [Procedure/Vorbehandlung](Procedure-Vorbehandlung.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-ems|current/StructureDefinition/StructureDefinition-ch-ems-ext-performer-qualification.json)

### Formal Views of Extension Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-ems-ext-performer-qualification.csv), [Excel](../StructureDefinition-ch-ems-ext-performer-qualification.xlsx), [Schematron](../StructureDefinition-ch-ems-ext-performer-qualification.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-ems-ext-performer-qualification",
  "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-performer-qualification",
  "version" : "2.0.1",
  "name" : "CHEmsExtPerformerQualification",
  "title" : "CH EMS Extension: Performer Qualification",
  "status" : "active",
  "date" : "2026-12-18T05:51:14+00:00",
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
  "description" : "Extension to define the qualification of the person(s) who performed the pretreatment before the arrival of the emergency medical service, e.g. a layperson, a first responder or a healthcare professional. The qualification is coded from the IVR Pretreatment value set. This extension does not duplicate Procedure.performer: Procedure.performer references the concrete actor (e.g. Practitioner, Organization), whereas this extension only classifies the performer by qualification, as the individual performer is usually not known or not documented in the EMS protocol.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  }],
  "kind" : "complex-type",
  "abstract" : false,
  "context" : [{
    "type" : "element",
    "expression" : "Procedure"
  }],
  "type" : "Extension",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Extension",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Extension",
      "path" : "Extension",
      "short" : "CH EMS Extension: Performer Qualification",
      "definition" : "Extension to define the qualification of the person(s) who performed the pretreatment before the arrival of the emergency medical service, e.g. a layperson, a first responder or a healthcare professional. The qualification is coded from the IVR Pretreatment value set. This extension does not duplicate Procedure.performer: Procedure.performer references the concrete actor (e.g. Practitioner, Organization), whereas this extension only classifies the performer by qualification, as the individual performer is usually not known or not documented in the EMS protocol."
    },
    {
      "id" : "Extension.extension",
      "path" : "Extension.extension",
      "max" : "0"
    },
    {
      "id" : "Extension.url",
      "path" : "Extension.url",
      "fixedUri" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-performer-qualification"
    },
    {
      "id" : "Extension.value[x]",
      "path" : "Extension.value[x]",
      "min" : 1,
      "type" : [{
        "code" : "CodeableConcept",
        "profile" : ["http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-codeableconcept"]
      }],
      "binding" : {
        "strength" : "extensible",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-preTreatment"
      }
    }]
  }
}

```
