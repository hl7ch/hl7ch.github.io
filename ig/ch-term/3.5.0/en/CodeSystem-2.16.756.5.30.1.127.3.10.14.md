# ch-ehealth-codesystem-agentRole - CH Term (R4) v3.5.0

## CodeSystem: ch-ehealth-codesystem-agentRole 

This Code system is referenced in the definition of the following value sets:

* [EprAgentRole](ValueSet-EprAgentRole.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "2.16.756.5.30.1.127.3.10.14",
  "meta" : {
    "source" : "https://art-decor.org/fhir/ValueSet/2.16.756.5.30.1.127.3.10.13.1--20191103143439"
  },
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2019-11-03T14:34:39+02:00"
    }
  }],
  "url" : "urn:oid:2.16.756.5.30.1.127.3.10.14",
  "version" : "3.5.0",
  "name" : "ChEhealthCodesystemAgentRole",
  "title" : "ch-ehealth-codesystem-agentRole",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-16T17:24:27+00:00",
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
  "description" : "Role codes as per Annex 5 EPRO-FDHA, CH:ATC, version July 2019",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "concept" : [{
    "code" : "GRP",
    "display" : "Group"
  }]
}

```
