# DocumentEntry.Ext.EprDeletionStatus - CH Term (R4) v3.5.0

## ValueSet: DocumentEntry.Ext.EprDeletionStatus 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/DocumentEntry.Ext.EprDeletionStatus) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "DocumentEntry.Ext.EprDeletionStatus",
  "meta" : {
    "source" : "https://art-decor.org/fhir/ValueSet/2.16.756.5.30.1.127.3.10.15.3--20230531200428",
    "profile" : ["http://hl7.org/fhir/StructureDefinition/shareablevalueset"]
  },
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2023-05-31T20:04:28+02:00"
    }
  }],
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/DocumentEntry.Ext.EprDeletionStatus",
  "identifier" : [{
    "use" : "official",
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.756.5.30.1.127.3.10.15.3"
  }],
  "version" : "3.5.0",
  "name" : "DocumentEntryExtEprDeletionStauts",
  "title" : "DocumentEntry.Ext.EprDeletionStatus",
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
  "description" : "Deletion codes as per supplement 1 to Annex 5 EPRO-FDHA.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "immutable" : false,
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "urn:oid:2.16.756.5.30.1.127.3.10.18",
      "concept" : [{
        "code" : "urn:e-health-suisse:2019:deletionStatus:deletionProhibited",
        "display" : "Deletion prohibited"
      },
      {
        "code" : "urn:e-health-suisse:2019:deletionStatus:deletionRequested",
        "display" : "Deletion requested"
      },
      {
        "code" : "urn:e-health-suisse:2019:deletionStatus:deletionNotRequested",
        "display" : "Deletion not Requested"
      }]
    }]
  }
}

```
