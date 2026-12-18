# IVR Violence Form - CH EMS (R4) v2.0.0

## ValueSet: IVR Violence Form 

 **References** 

* [CH EMS Extension: Violence](StructureDefinition-ch-ems-ext-violence.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-violenceForm",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-violenceForm",
  "version" : "2.0.0",
  "name" : "IVRVSviolenceForm",
  "title" : "IVR Violence Form",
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
  "description" : "List of types of violence against ambulance personnel.",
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
        "code" : "260413007",
        "display" : "None"
      },
      {
        "code" : "284616006",
        "display" : "Verbally threatening behaviour"
      },
      {
        "code" : "12405001",
        "display" : "Spitting"
      },
      {
        "code" : "248109002",
        "display" : "Sexual offence"
      },
      {
        "code" : "74964007",
        "display" : "Other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000043",
        "display" : "Contumeliousness"
      },
      {
        "code" : "1000044",
        "display" : "Pelting with items"
      },
      {
        "code" : "1000045",
        "display" : "Unwanted touching"
      },
      {
        "code" : "1000046",
        "display" : "Hustling"
      },
      {
        "code" : "1000049",
        "display" : "Slight corporal attack"
      },
      {
        "code" : "1000050",
        "display" : "Schwerer körperlicher Angriff"
      },
      {
        "code" : "1000059",
        "display" : "Threat with weapon"
      },
      {
        "code" : "1000060",
        "display" : "Violation by weapon"
      }]
    }]
  }
}

```
