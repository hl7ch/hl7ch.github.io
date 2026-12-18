# IVR Location Type - CH EMS (R4) v2.0.1

## ValueSet: IVR Location Type 

 **References** 

* [CH EMS Location: Location and Destination](StructureDefinition-ch-ems-location-locationdestination.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-locationType",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-locationType",
  "version" : "2.0.1",
  "name" : "IVRVSlocationType",
  "title" : "IVR Location Type",
  "status" : "active",
  "experimental" : false,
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
  "description" : "List of types of event locations.",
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
        "code" : "257564005",
        "display" : "Apartment"
      },
      {
        "code" : "257688003",
        "display" : "Residential home"
      },
      {
        "code" : "285141008",
        "display" : "Work environment"
      },
      {
        "code" : "257704009",
        "display" : "Sports ground"
      },
      {
        "code" : "257710009",
        "display" : "Street"
      },
      {
        "code" : "257674002",
        "display" : "Public building"
      },
      {
        "code" : "257603009",
        "display" : "Educational establishment"
      },
      {
        "code" : "83891005",
        "display" : "Doctor's office"
      },
      {
        "code" : "22232009",
        "display" : "Hospital"
      },
      {
        "code" : "274409007",
        "display" : "Special care unit"
      },
      {
        "code" : "74964007",
        "display" : "other"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000054",
        "display" : "Unknown"
      }]
    }]
  }
}

```
