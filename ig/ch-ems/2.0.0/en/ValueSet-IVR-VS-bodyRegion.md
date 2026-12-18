# IVR Body Region - CH EMS (R4) v2.0.0

## ValueSet: IVR Body Region 

 **References** 

* [CH EMS Observation: Diagnosis](StructureDefinition-ch-ems-observation-diagnosis.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

The mapping of some terms of the IVR diagnosis list to SNOMED CT concepts still needs to be verified with the IVR, in particular the combined body regions. The codes of these body regions may change, see [#75](https://github.com/hl7ch/ch-ems/issues/75).

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-bodyRegion",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-bodyRegion",
  "version" : "2.0.0",
  "name" : "IVRVSbodyRegion",
  "title" : "IVR Body Region",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:45:43+00:00",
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
  "description" : "List of the body regions of the IVR diagnosis list. The body region is recorded in addition to a traumatological diagnosis (type of injury), e.g. closed fracture of the forearm. Where a SNOMED CT body structure fits, the body region is coded with SNOMED CT; otherwise it is an IVR code.",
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
        "code" : "818983003",
        "display" : "Abdomen"
      },
      {
        "code" : "81745001",
        "display" : "Eye structure"
      },
      {
        "code" : "69536005",
        "display" : "Head structure"
      },
      {
        "code" : "127949000",
        "display" : "Elbow region structure"
      },
      {
        "code" : "56459004",
        "display" : "Foot structure"
      },
      {
        "code" : "71934003",
        "display" : "Genital structure"
      },
      {
        "code" : "45048000",
        "display" : "Neck structure"
      },
      {
        "code" : "85562004",
        "display" : "Hand structure"
      },
      {
        "code" : "8205005",
        "display" : "Wrist region structure"
      },
      {
        "code" : "661005",
        "display" : "Jaw region structure"
      },
      {
        "code" : "72696002",
        "display" : "Knee region structure"
      },
      {
        "code" : "344001",
        "display" : "Ankle region structure"
      },
      {
        "code" : "312533001",
        "display" : "Structure of mouth and/or pharynx"
      },
      {
        "code" : "45206002",
        "display" : "Nasal structure"
      },
      {
        "code" : "40983000",
        "display" : "Upper arm structure"
      },
      {
        "code" : "68367000",
        "display" : "Thigh structure"
      },
      {
        "code" : "117590005",
        "display" : "Ear structure"
      },
      {
        "code" : "16982005",
        "display" : "Shoulder region structure"
      },
      {
        "code" : "51185008",
        "display" : "Thoracic structure"
      },
      {
        "code" : "14975008",
        "display" : "Forearm structure"
      },
      {
        "code" : "30021000",
        "display" : "Lower leg structure"
      },
      {
        "code" : "46862004",
        "display" : "Buttock structure"
      },
      {
        "code" : "245543004",
        "display" : "Dentition"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000228",
        "display" : "Pelvis or hip"
      },
      {
        "code" : "1000232",
        "display" : "Back or spine"
      }]
    }]
  }
}

```
