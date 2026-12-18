# IVR Infection Transport Precaution Personnel - CH EMS (R4) v2.0.0

## ValueSet: IVR Infection Transport Precaution Personnel 

 **References** 

* [CH EMS Procedure: Precautions Infection](StructureDefinition-ch-ems-procedure-precautionsinfection.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-InfectPersPrecaution",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-InfectPersPrecaution",
  "version" : "2.0.0",
  "name" : "Ech0207InfectPersPrecaution",
  "title" : "IVR Infection Transport Precaution Personnel",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:51:20+00:00",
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
  "description" : "List of precautions to be taken by staff when transporting infected persons.",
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
        "code" : "409528009",
        "display" : "Surgical face mask"
      },
      {
        "code" : "469008007",
        "display" : "Airway protection face mask"
      },
      {
        "code" : "38126007",
        "display" : "Safety goggles"
      },
      {
        "code" : "52291003",
        "display" : "Gloves"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000068",
        "display" : "Disinfection of hands by Virugard"
      },
      {
        "code" : "1000069",
        "display" : "Disinfection of hands by Sterilium"
      },
      {
        "code" : "1000070",
        "display" : "Operation clothes"
      },
      {
        "code" : "1000071",
        "display" : "Clothes change after mission"
      },
      {
        "code" : "1000072",
        "display" : "Hazmat suit, ventilated"
      },
      {
        "code" : "1000073",
        "display" : "Other protective action"
      }]
    }]
  }
}

```
