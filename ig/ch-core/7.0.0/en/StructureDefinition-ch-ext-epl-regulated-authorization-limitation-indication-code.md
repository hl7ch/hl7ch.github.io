# Indication Code - CH Core (R4) v7.0.0

## Extension: Indication Code 

**Context of Use**

**Usage info**

**Usages:**

* Use this Extension: [CH Core Immunization Recommendation](StructureDefinition-ch-core-immunization-recommendation.md), [CH Core Immunization](StructureDefinition-ch-core-immunization.md), [CH Core MedicationAdministration](StructureDefinition-ch-core-medicationadministration.md), [CH Core MedicationDispense](StructureDefinition-ch-core-medicationdispense.md)... Show 2 more, [CH Core MedicationRequest](StructureDefinition-ch-core-medicationrequest.md) and [CH Core MedicationStatement](StructureDefinition-ch-core-medicationstatement.md)
* Examples for this Extension: [ImmunizationRecommendation/CHCoreImmunizationRecommendationExample](ImmunizationRecommendation-CHCoreImmunizationRecommendationExample.md), [MedicationDispense/MedDisAbirateron](MedicationDispense-MedDisAbirateron.md), [MedicationRequest/MedReqAbirateron](MedicationRequest-MedReqAbirateron.md) and [MedicationStatement/MedicationStatementAbirateron](MedicationStatement-MedicationStatementAbirateron.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-core|current/StructureDefinition/StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.json)

### Formal Views of Extension Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.csv), [Excel](../StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.xlsx), [Schematron](../StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-ext-epl-regulated-authorization-limitation-indication-code",
  "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epl-regulated-authorization-limitation-indication-code",
  "version" : "7.0.0",
  "name" : "ChEplRegulatedAuthorizationLimitationIndicationCode",
  "title" : "Indication Code",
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
  "description" : "Indication Code, as defined by the [FOPH list of healthcare benefits](https://fhir.ch/ig/ch-epl/index.html) to be conveyed when referring to prescription/dispense/billing of medicinal products subject to a price model as defined by the FOPH.\n\n**Background:** This extension was introduced in CH Core because the indication code of the FOPH Specialities List (SL) has to be conveyed in billing and medication workflows:\n* **Billing:** The XML standard [generalInvoice 5.0](https://www.forum-datenaustausch.ch/xml-standards/rechnung) of Forum Datenaustausch conveys the SL indication code for drug records (tariff type 402) as `xtra_service` with the token `SLIndication` (e.g. `SLIndication='21316.01'`), see the documentation [generalInvoiceRequest500.chm](https://www.forum-datenaustausch.ch/download_file/a9603080-9f90-49c2-ad0d-f1f48f410f12/412) (chapter xtra_service). [CH ALIS Connect](https://fhir.ch/ig/ch-alis-connect/) maps the ALIS parameter `SLIndicationCode` to this extension in its [ChargeItem profile](https://fhir.ch/ig/ch-alis-connect/StructureDefinition-ch-alis-connect-chargeitem.html), so that the code can be conveyed from the clinical system to the invoice.\n\n**Regulation:** Since 1 July 2026 the indication code has to be stated on every prescription and invoice in the ambulatory sector for medicinal products subject to a price model (mark \"MP\" in the SL). From 1 January 2027 insurers may return invoices without the indication code. For medicinal products without a price model, and for DRG case flat rates and supplementary remunerations, the indication code is recommended but optional. See the FOPH [circular of 19 February 2026](https://www.bag.admin.ch/dam/fr/sd-web/PtwrsnPGN-1j/Circulaire%20de%20l%27OFSP%20sur%20la%20transmission%20du%20code%20d%27indication%20du%2019%20f%C3%A9vrier%202026.pdf) and [information letter of 9 July 2026](https://www.bag.admin.ch/dam/fr/sd-web/jSVgsQjjcLZY/Lettre%20d%60information%20sur%20la%20transmission%20du%20code%20d%E2%80%99indication%20du%209%20juillet%202026.pdf), legal basis Art. 42 para. 3 KVG and Art. 59 para. 1 KVV.\n\n**Usage:** The extension is optional in the CH Core profiles, derived implementation guides (e.g. CH ALIS Connect) define where it is required to fulfil the regulation above.\n\n**Code list:** The indication codes are assigned and maintained by the FOPH as part of the SL and are published together with the SL (see [CH EPL](https://fhir.ch/ig/ch-epl/StructureDefinition-regulatedAuthorization-limitation.html), indicationCode). Since 1 August 2026 the ePL generates the indication code automatically for newly entered limitations. CH Core does not define or maintain this code list, updates follow the publication of the SL by the FOPH.",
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
    "expression" : "ChargeItem"
  },
  {
    "type" : "element",
    "expression" : "Immunization"
  },
  {
    "type" : "element",
    "expression" : "ImmunizationRecommendation.recommendation"
  },
  {
    "type" : "element",
    "expression" : "MedicationAdministration"
  },
  {
    "type" : "element",
    "expression" : "MedicationDispense"
  },
  {
    "type" : "element",
    "expression" : "MedicationRequest"
  },
  {
    "type" : "element",
    "expression" : "MedicationStatement"
  }],
  "type" : "Extension",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Extension",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Extension.extension",
      "path" : "Extension.extension",
      "max" : "0"
    },
    {
      "id" : "Extension.url",
      "path" : "Extension.url",
      "fixedUri" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epl-regulated-authorization-limitation-indication-code"
    },
    {
      "id" : "Extension.value[x]",
      "path" : "Extension.value[x]",
      "short" : "The indication code assigned by the FOPH for this medicinal product and indication.",
      "definition" : "The [indication code assigned by the FOPH for this medicinal product and indication](https://fhir.ch/ig/ch-epl/StructureDefinition-regulatedAuthorization-limitation.html). Normally a code that looks like XXXXX.XX with the first 5 digits being the FOPH dossier number, followed by a dot and then by two digits which are a sequence of defined indications by the FOPH.",
      "min" : 1,
      "type" : [{
        "code" : "string"
      }]
    }]
  }
}

```
