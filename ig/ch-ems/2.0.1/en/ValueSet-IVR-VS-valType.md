# IVR Valuables Type - CH EMS (R4) v2.0.1

## ValueSet: IVR Valuables Type 

 **References** 

* [CH EMS Extension: Valuables Patient](StructureDefinition-ch-ems-ext-valuablespatient.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-valType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-valType",
  "version" : "2.0.1",
  "name" : "IVRVSvalTxpe",
  "title" : "IVR Valuables Type",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:46:58+00:00",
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
  "description" : "List of types of the patient's valuables.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "74964007",
        "display" : "Other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000126",
        "display" : "Wedding ring"
      },
      {
        "code" : "1000127",
        "display" : "Wallet"
      },
      {
        "code" : "1000128",
        "display" : "Wrist watch"
      },
      {
        "code" : "1000129",
        "display" : "Fingerring"
      },
      {
        "code" : "1000130",
        "display" : "Necklace"
      },
      {
        "code" : "1000131",
        "display" : "Billfold"
      },
      {
        "code" : "1000132",
        "display" : "Handbag"
      },
      {
        "code" : "1000133",
        "display" : "Bag"
      }]
    }]
  }
}

```
