# CH ALIS ParamTyp - CH ALIS Connect (R4) v1.0.0

## CodeSystem: CH ALIS ParamTyp 

This Code system is referenced in the definition of the following value sets:

* [CH ALIS ParamTyp ValueSet](ValueSet-ch-alis-connect-paramtyp.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "ch-alis-connect-paramtyp",
  "url" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-paramtyp",
  "version" : "1.0.0",
  "name" : "ChAlisParamTyp",
  "title" : "CH ALIS ParamTyp",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:47:43+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This code system defines the ParamTyp.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 33,
  "concept" : [{
    "code" : "Duration"
  },
  {
    "code" : "Length"
  },
  {
    "code" : "Depth"
  },
  {
    "code" : "Extension"
  },
  {
    "code" : "Fracture",
    "display" : "Fracture",
    "definition" : "Fracture. Datatype: boolean, ParamValue j (yes) or n (no)."
  },
  {
    "code" : "RiscClass"
  },
  {
    "code" : "SGICategory"
  },
  {
    "code" : "Region"
  },
  {
    "code" : "Side",
    "display" : "Side",
    "definition" : "Side. Datatype: code, ParamValue l (left), r (right) or b (both sides)."
  },
  {
    "code" : "BMI",
    "display" : "BMI",
    "definition" : "Body Mass Index. Mapped to ChargeItem.supportingInformation (reference to a BMI Observation) instead of the generic ParameterV40 extension."
  },
  {
    "code" : "Indication",
    "display" : "Indication",
    "definition" : "Indication. Datatype: boolean, ParamValue j (yes) or n (no)."
  },
  {
    "code" : "AdditionalText"
  },
  {
    "code" : "Resource"
  },
  {
    "code" : "AccountNumber"
  },
  {
    "code" : "Billable",
    "display" : "Billable",
    "definition" : "Billable. Datatype: boolean, ParamValue j (yes) or n (no). Mapped to ChargeItem.status (billable | not-billable) instead of the generic ParameterV40 extension."
  },
  {
    "code" : "GuarantorID"
  },
  {
    "code" : "Amount",
    "display" : "Amount",
    "definition" : "Mapped to ChargeItem.priceOverride.value instead of the generic ParameterV40 extension."
  },
  {
    "code" : "InternalAmount"
  },
  {
    "code" : "Validity"
  },
  {
    "code" : "Validate"
  },
  {
    "code" : "ValReason"
  },
  {
    "code" : "SomaticRehabilitation",
    "display" : "SomaticRehabilitation",
    "definition" : "Somatic rehabilitation. Datatype: boolean, ParamValue j (yes) or n (no)."
  },
  {
    "code" : "Given"
  },
  {
    "code" : "ServiceText"
  },
  {
    "code" : "ClientUnit"
  },
  {
    "code" : "NumberofParticipants"
  },
  {
    "code" : "Application"
  },
  {
    "code" : "ATCCode"
  },
  {
    "code" : "Dose",
    "display" : "Dose",
    "definition" : "Dosis bei Medikamenten (dose of a medication)."
  },
  {
    "code" : "SLIndicationCode",
    "display" : "SLIndicationCode",
    "definition" : "Indikationscode aus der SL (Spezialitätenliste). Mapped to the CH Core regulated-authorization indication-code extension (ChargeItem.extension:SLIndicationCode) instead of the generic ParameterV40 extension."
  },
  {
    "code" : "Code207",
    "display" : "Code207",
    "definition" : "Nicht substituierbares Medikament (medication that must not be substituted)."
  },
  {
    "code" : "FraFree",
    "display" : "FraFree",
    "definition" : "Franchise befreite Vorsorgeleistung (preventive service exempt from the deductible)."
  },
  {
    "code" : "MidnightCensus",
    "display" : "MidnightCensus",
    "definition" : "Dauert eine Sitzung über Mitternacht, so muss dieses Attribut auf allen zu dieser Sitzung gehörenden Leistungen gesetzt werden (if a session lasts past midnight, this attribute must be set on all services of that session)."
  }]
}

```
