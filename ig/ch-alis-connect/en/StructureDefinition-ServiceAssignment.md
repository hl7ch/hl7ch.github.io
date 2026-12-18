# CH ALIS Leistungsschnittstelle - ServiceAssignment - CH ALIS Connect (R4) v1.0.0

## Logical Model: CH ALIS Leistungsschnittstelle - ServiceAssignment 

**Usages:**

* Use this Logical Model: [CH ALIS Leistungsschnittstelle - Service](StructureDefinition-Service.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-alis-connect|current/StructureDefinition/StructureDefinition-ServiceAssignment.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ServiceAssignment.csv), [Excel](../StructureDefinition-ServiceAssignment.xlsx) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ServiceAssignment",
  "extension" : [{
    "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-namespace",
    "valueUri" : "noNamespace"
  }],
  "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ServiceAssignment",
  "version" : "1.0.0",
  "name" : "ChAlisLeistungsschnittstelleServiceAssignment",
  "title" : "CH ALIS Leistungsschnittstelle - ServiceAssignment",
  "status" : "active",
  "date" : "2026-12-18T06:47:43+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This logical model describes the ServiceAssignment of 'Leistungsschnittstelle ALIS Version 5.1'.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "kind" : "logical",
  "abstract" : false,
  "type" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ServiceAssignment",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Base",
  "derivation" : "specialization",
  "differential" : {
    "element" : [{
      "id" : "ServiceAssignment",
      "path" : "ServiceAssignment",
      "short" : "CH ALIS Leistungsschnittstelle - ServiceAssignment",
      "definition" : "3.21(*) \tLeistungszuordnung\t\tZuordnung von Labor-, Pathologie- oder Berichtsleistungen gemäss Tarifvertrag Anhang B, Kapitel 4\tOptional\tServiceAssignment"
    },
    {
      "id" : "ServiceAssignment.orderingProviderID",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "OrderingProviderID"
      }],
      "path" : "ServiceAssignment.orderingProviderID",
      "short" : "3.21.1 (*)\tAuftraggeber \tAlphanum.\tOE\tOptional\tOrderingProviderID",
      "definition" : "3.21.1 (*)\tAuftraggeber \tAlphanum.\tOE\tOptional\tOrderingProviderID",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "ServiceAssignment.orderSectionCode",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "OrderSectionCode"
      }],
      "path" : "ServiceAssignment.orderSectionCode",
      "short" : "3.21.2 (*)\tAuftraggeber Fachbereich\tAlphanum, Max. 9 Zeichen\tFachbereich gemäss OAAT Reglement Fachbereiche\tOptional\tOrderSectionCode",
      "definition" : "3.21.2 (*)\tAuftraggeber Fachbereich\tAlphanum, Max. 9 Zeichen\tFachbereich gemäss OAAT Reglement Fachbereiche\tOptional\tOrderSectionCode",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "ServiceAssignment.orderDate",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "OrderDate"
      }],
      "path" : "ServiceAssignment.orderDate",
      "short" : "3.21.3 (*)\tAuftragsdatum\tXML-Format Datetime\tAuftragsdatum bzw. bei Folgeauftrag ohne Sitzung Datum der Sitzung der Probeentnahme oder Datum der letzten im Bericht beschriebenen Sitzung.\tOptional\tOrderDate",
      "definition" : "3.21.3 (*)\tAuftragsdatum\tXML-Format Datetime\tAuftragsdatum bzw. bei Folgeauftrag ohne Sitzung Datum der Sitzung der Probeentnahme oder Datum der letzten im Bericht beschriebenen Sitzung.\tOptional\tOrderDate",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/DateTime"
      }]
    },
    {
      "id" : "ServiceAssignment.followUpOrder",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "FollowUpOrder"
      }],
      "path" : "ServiceAssignment.followUpOrder",
      "short" : "3.21.4 (*)\tFolgeauftrag\tBoolean\tFlag für Anzeige Folgeauftrag\tOptional\tFollowUpOrder",
      "definition" : "3.21.4 (*)\tFolgeauftrag\tBoolean\tFlag für Anzeige Folgeauftrag\tOptional\tFollowUpOrder",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Boolean"
      }]
    }]
  }
}

```
