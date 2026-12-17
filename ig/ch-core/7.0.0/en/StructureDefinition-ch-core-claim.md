# CH Core Claim - CH Core (R4) v7.0.0

## Resource Profile: CH Core Claim 

### Relation to Swiss billing standards

| | | |
| :--- | :--- | :--- |
| [Forum Datenaustausch – generalInvoice 5.0](https://www.forum-datenaustausch.ch/xml-standards/rechnung) | Content of the invoice | Yes, see[Mappings](StructureDefinition-ch-core-claim-mappings.md) |
| SHIP ([eCH-0234](https://www.ech.ch/de/ech/ech-0234),[eCH-0235](https://www.ech.ch/de/ech/ech-0235),[eCH-0236](https://www.ech.ch/de/ech/ech-0236),[eCH-0237](https://www.ech.ch/de/ech/ech-0237),[eCH-0253](https://www.ech.ch/de/ech/ech-0253)) | Process and message exchange for administrative cases between service providers and payers | No |

The mapping covers the Forum Datenaustausch generalInvoice 5.0, which replaces version 4.5 (mapped in CH Core STU 6).

SHIP (Swiss Health Information Processing), operated by SASIS AG and published as eCH standards, defines the process and messages for administrative cases (e.g. opening a case, cost approval, transmitting the invoice and the payer's response). SHIP does not define its own invoice content: in the sub-process for invoicing, the invoice is sent as an XML attachment in the Forum Datenaustausch format, and the SHIP message itself only carries process metadata and a reference to the invoice. The version of the Forum Datenaustausch invoice to be used with SHIP is defined by the respective eCH process standard; at the time of publication, eCH-0236 V2.0.0 and eCH-0253 V1.0.0 still reference generalInvoice 4.5. Process and messaging aspects of SHIP are not represented by the Claim resource and are out of scope of this profile.

**Usages:**

* Examples for this Profile: [Claim/ClaimInpatientTreatmentPsychiatry](Claim-ClaimInpatientTreatmentPsychiatry.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-core|current/StructureDefinition/StructureDefinition-ch-core-claim.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-core-claim.csv), [Excel](../StructureDefinition-ch-core-claim.xlsx), [Schematron](../StructureDefinition-ch-core-claim.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-core-claim",
  "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-claim",
  "version" : "7.0.0",
  "name" : "CHCoreClaim",
  "title" : "CH Core Claim",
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
  "description" : "Base definition of the claim resource for the representation of a list of professional services (e.g. doctor's visit) and products (e.g. medication) that have been or are to be provided for a patient. The profile defines general basic elements that can occur in Swiss use cases. In Switzerland, the content of invoices between service providers and payers is defined by the XML standards of the Forum Datenaustausch; a mapping to the 'Generelle Rechnung 5.0' (generalInvoice 5.0) is provided (see Mappings).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "ch-core-claim-to-forum-datenaustausch",
    "uri" : "https://www.forum-datenaustausch.ch/xml-standards/rechnung",
    "name" : "Forum Datenaustausch: Generelle Rechnung 5.0"
  },
  {
    "identity" : "workflow",
    "uri" : "http://hl7.org/fhir/workflow",
    "name" : "Workflow Pattern"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  },
  {
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "Claim",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Claim",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Claim",
      "path" : "Claim",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:request/invoice:payload"
      }]
    },
    {
      "id" : "Claim.extension",
      "path" : "Claim.extension",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "url"
        }],
        "ordered" : false,
        "rules" : "open"
      }
    },
    {
      "id" : "Claim.extension:biller",
      "path" : "Claim.extension",
      "sliceName" : "biller",
      "short" : "Biller in the case of a professional service or product provided.",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-biller"]
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:billers (invoice:biller_gln, invoice:biller_zsr)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Biller / Rechnungssteller / Auteur facture / Fatturante"
      }]
    },
    {
      "id" : "Claim.identifier",
      "path" : "Claim.identifier",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:invoice (request_timestamp, request_date, request_id)",
        "comment" : "The invoice object reference (request_timestamp, request_date, request_id) identifies the invoice and is identical in all requests for the same invoice (request_subtype normal, copy, storno, refund). The guid of invoice:request identifies the individual XML document and is therefore not mapped to Claim.identifier."
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Document identifier / Dokument Identifikation / Document Identification / Documento Identificazione"
      }]
    },
    {
      "id" : "Claim.status",
      "path" : "Claim.status",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:payload (request_subtype)",
        "comment" : "normal: new Claim with status active; storno: the original Claim is updated to status cancelled; copy: the identical Claim (same identifier) is sent again and is not represented as a separate Claim"
      }]
    },
    {
      "id" : "Claim.type",
      "path" : "Claim.type",
      "binding" : {
        "strength" : "extensible",
        "valueSet" : "http://fhir.ch/ig/ch-core/ValueSet/bfs-medstats-20-encounterclass"
      },
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:treatment (treatment)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Treatment type / Behandlungsart / Type admission / Tipo di ammissione"
      }]
    },
    {
      "id" : "Claim.patient",
      "path" : "Claim.patient",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-patient"]
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:patient"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Patient / Patient / Patient / Paziente"
      }]
    },
    {
      "id" : "Claim.billablePeriod",
      "path" : "Claim.billablePeriod",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:treatment (date_begin, date_end)"
      }]
    },
    {
      "id" : "Claim.created",
      "path" : "Claim.created",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:invoice (request_date)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Invoice date / Rechnungsdatum / Date facture / Data fattura"
      }]
    },
    {
      "id" : "Claim.provider",
      "path" : "Claim.provider",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner",
        "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitionerrole",
        "http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:providers (invoice:provider_gln, invoice:provider_zsr)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Provider / Leistungserbringer / Four. de prestations / Prestatario"
      }]
    },
    {
      "id" : "Claim.related",
      "path" : "Claim.related",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:payload (request_subtype = refund)",
        "comment" : "refund: Claim with the same identifier as the original Claim, related.claim references the original Claim, related.relationship = http://terminology.hl7.org/CodeSystem/ex-relatedclaimrelationship#prior, item.quantity is 0 for correctly invoiced and negated for refunded services"
      }]
    },
    {
      "id" : "Claim.careTeam",
      "path" : "Claim.careTeam",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:partners/invoice:partner"
      }]
    },
    {
      "id" : "Claim.careTeam.provider",
      "path" : "Claim.careTeam.provider",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:partners/invoice:partner (gln, zsr)"
      }]
    },
    {
      "id" : "Claim.careTeam.role",
      "path" : "Claim.careTeam.role",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:partners/invoice:partner (type, type_title)"
      }]
    },
    {
      "id" : "Claim.supportingInfo",
      "path" : "Claim.supportingInfo",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "category"
        }],
        "rules" : "open"
      }
    },
    {
      "id" : "Claim.supportingInfo:treatmentReason",
      "path" : "Claim.supportingInfo",
      "sliceName" : "treatmentReason",
      "min" : 0,
      "max" : "1"
    },
    {
      "id" : "Claim.supportingInfo:treatmentReason.category",
      "path" : "Claim.supportingInfo.category",
      "patternCodeableConcept" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/claiminformationcategory",
          "code" : "patientreasonforvisit"
        }]
      }
    },
    {
      "id" : "Claim.supportingInfo:treatmentReason.code",
      "path" : "Claim.supportingInfo.code",
      "short" : "Treatment reason",
      "min" : 1,
      "binding" : {
        "strength" : "preferred",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/treatmentreason"
      },
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:treatment (reason)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Treatment reason / Behandlungsgrund / Motif traitement / Motivo trattamento"
      }]
    },
    {
      "id" : "Claim.supportingInfo:remark",
      "path" : "Claim.supportingInfo",
      "sliceName" : "remark",
      "min" : 0,
      "max" : "1"
    },
    {
      "id" : "Claim.supportingInfo:remark.category",
      "path" : "Claim.supportingInfo.category",
      "patternCodeableConcept" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/claiminformationcategory",
          "code" : "info"
        }]
      }
    },
    {
      "id" : "Claim.supportingInfo:remark.value[x]",
      "path" : "Claim.supportingInfo.value[x]",
      "slicing" : {
        "discriminator" : [{
          "type" : "type",
          "path" : "$this"
        }],
        "ordered" : false,
        "rules" : "open"
      },
      "min" : 1
    },
    {
      "id" : "Claim.supportingInfo:remark.value[x]:valueString",
      "path" : "Claim.supportingInfo.value[x]",
      "sliceName" : "valueString",
      "short" : "Remark",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:remark"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Remark / Bemerkung / Commentaire / Osservazioni"
      }]
    },
    {
      "id" : "Claim.diagnosis.diagnosis[x]",
      "path" : "Claim.diagnosis.diagnosis[x]",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:treatment/invoice:diagnosis (type, code)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Diagnosis / Diagnose / Diagnostic / Diagnosi"
      }]
    },
    {
      "id" : "Claim.insurance.coverage",
      "path" : "Claim.insurance.coverage",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-coverage"]
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:insurance"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:law (type, card_id, insured_id)"
      }]
    },
    {
      "id" : "Claim.insurance.preAuthRef",
      "path" : "Claim.insurance.preAuthRef",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:credit (request_id)",
        "comment" : "Reference to the cost approval (Kostengutsprache) of the General Credit Request"
      }]
    },
    {
      "id" : "Claim.item.extension",
      "path" : "Claim.item.extension",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "url"
        }],
        "ordered" : false,
        "rules" : "open"
      }
    },
    {
      "id" : "Claim.item.extension:responsible",
      "path" : "Claim.item.extension",
      "sliceName" : "responsible",
      "short" : "Responsible for the service or product provided",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-responsible"]
      }],
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (responsible_id)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Responsible / Verantwortlicher / Responsable / Responsabile"
      }]
    },
    {
      "id" : "Claim.item.sequence",
      "path" : "Claim.item.sequence",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (record_id)"
      }]
    },
    {
      "id" : "Claim.item.careTeamSequence",
      "path" : "Claim.item.careTeamSequence",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (provider_id)"
      }]
    },
    {
      "id" : "Claim.item.category.coding",
      "path" : "Claim.item.category.coding",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "system"
        }],
        "rules" : "open"
      }
    },
    {
      "id" : "Claim.item.category.coding:tariff",
      "path" : "Claim.item.category.coding",
      "sliceName" : "tariff",
      "short" : "Tariff",
      "min" : 0,
      "max" : "1",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Tariff / Tarif / Tarif / Tarifa"
      }]
    },
    {
      "id" : "Claim.item.category.coding:tariff.system",
      "path" : "Claim.item.category.coding.system",
      "min" : 1,
      "patternUri" : "http://forum-datenaustausch.ch/tariff"
    },
    {
      "id" : "Claim.item.category.coding:tariff.code",
      "path" : "Claim.item.category.coding.code",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (tariff_type)"
      }]
    },
    {
      "id" : "Claim.item.productOrService",
      "path" : "Claim.item.productOrService",
      "short" : "Tariff number",
      "comment" : "For tariff positions, the code system is identified by the Forum Datenaustausch tariff type (see [NamingSystem Forum Datenaustausch Tariff Type](http://fhir.ch/ig/ch-term/NamingSystem-forum-datenaustausch-tariff.html)), i.e. http://forum-datenaustausch.ch/tariff/[tariff_type], e.g. http://forum-datenaustausch.ch/tariff/007 for TARDOC or http://forum-datenaustausch.ch/tariff/005 for ambulatory flat rates.",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Tariff number / Tarifziffer / Code tarifaire / Cod. tariffa"
      }]
    },
    {
      "id" : "Claim.item.productOrService.coding",
      "path" : "Claim.item.productOrService.coding",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "system"
        }],
        "rules" : "open"
      }
    },
    {
      "id" : "Claim.item.productOrService.coding.code",
      "path" : "Claim.item.productOrService.coding.code",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (code)"
      }]
    },
    {
      "id" : "Claim.item.productOrService.coding.display",
      "path" : "Claim.item.productOrService.coding.display",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (name)"
      }]
    },
    {
      "id" : "Claim.item.productOrService.coding:GTIN",
      "path" : "Claim.item.productOrService.coding",
      "sliceName" : "GTIN",
      "min" : 0,
      "max" : "1"
    },
    {
      "id" : "Claim.item.productOrService.coding:GTIN.system",
      "path" : "Claim.item.productOrService.coding.system",
      "min" : 1,
      "patternUri" : "urn:oid:2.51.1.1"
    },
    {
      "id" : "Claim.item.serviced[x]",
      "path" : "Claim.item.serviced[x]",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (date_begin, date_end)"
      }]
    },
    {
      "id" : "Claim.item.quantity.value",
      "path" : "Claim.item.quantity.value",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (quantity)"
      },
      {
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "Quantity / Anzahl / Quantité / Quantità"
      }]
    },
    {
      "id" : "Claim.item.unitPrice",
      "path" : "Claim.item.unitPrice",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/invoice:service (unit), invoice:body/invoice:services/invoice:service_ex (unit_mt, unit_tt)"
      }]
    },
    {
      "id" : "Claim.item.factor",
      "path" : "Claim.item.factor",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/invoice:service (unit_factor), invoice:body/invoice:services/invoice:service_ex (unit_factor_mt, unit_factor_tt)"
      }]
    },
    {
      "id" : "Claim.item.net",
      "path" : "Claim.item.net",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (amount)"
      }]
    },
    {
      "id" : "Claim.item.subSite",
      "path" : "Claim.item.subSite",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/invoice:services/{invoice:service, invoice:service_ex} (body_location)"
      }]
    },
    {
      "id" : "Claim.total",
      "path" : "Claim.total",
      "mapping" : [{
        "identity" : "ch-core-claim-to-forum-datenaustausch",
        "map" : "invoice:body/{invoice:tiers_garant, invoice:tiers_soldant, invoice:tiers_payant}/invoice:balance (amount)"
      }]
    }]
  }
}

```
