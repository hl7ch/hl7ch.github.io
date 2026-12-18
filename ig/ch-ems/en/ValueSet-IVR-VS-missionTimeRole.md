# IVR Mission Time Role - CH EMS (R4) v2.0.1

## ValueSet: IVR Mission Time Role 

 **References** 

* [CH EMS Observation: Mission Time Status](StructureDefinition-ch-ems-observation-missiontimestatus.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-missionTimeRole",
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-missionTimeRole",
  "version" : "2.0.1",
  "name" : "IVRVSmissionTimeRole",
  "title" : "IVR Mission Time Role",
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
  "description" : "List of defined status times.",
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
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeitpunkt des Eingangs des Notrufs bei der Sanitätsnotrufzentrale Einsatzleitsystem der Sanitätsnotrufzentrale definiert Zeit des Alarmeingangs wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefertFalls keine Schnittstelle zum Einsatzleitsystem vorhanden ist muss der Rettungsdienst die Zeitangabe der Sanitätsnotrufzentrale zwingend übernehmen"
        }],
        "code" : "1000033",
        "display" : "Alarm"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeitpunkt, zu dem der Rettungsdienst von der Sanitätsnotrufzentrale alarmiert wurde Einsatzleitsystem der Sanitätsnotrufzentrale definiert Alarmierungszeit wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefertFalls keine Schnittstelle zum Einsatzleitsystem vorhanden ist muss der Rettungsdienst die Zeitangabe der Sanitätsnotrufzentrale zwingend übernehmen"
        }],
        "code" : "1000034",
        "display" : "Disposition"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeitpunkt des Ausrückens der ersten Einheit des Rettungsdienstes ausrückende Einheit erfasst die Zeit der Abfahrt wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000035",
        "display" : "Rollout"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeit des Eintreffens des Rettungsdienstes am Einsatzort gemäss Aufgebot Sanitätsnotrufzentrale ausrückende Einheit erfasst die Zeit der Abfahrt wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000036",
        "display" : "Arrival on scene"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "wird zur Zeit NICHT verwendet\nZeitpunkt des Eintreffens des Rettungsdienstes beim Patienten ausrückende Einheit erfasst die Zeit der Abfahrt wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000037",
        "display" : "Arrival patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeit der Abfahrt vom Ereignisort ausrückende Einheit erfasst die Zeit der Abfahrt wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000038",
        "display" : "Departure from scene"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeit der Ankunft am Zielort gemäss Einsatzauftrag oder EntscheidPatient/Notarzt/Rettungsdienst ausrückende Einheit erfasst die Zeit der Ankunft wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000039",
        "display" : "Arrival at target"
      },
      {
        "code" : "1000040",
        "display" : "Handover patient"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeit der Abfahrt des Rettungsdienstes ab Zielort. In der Regel ist dann ein neuer Einsatz bereits wieder möglich ausrückende Einheit erfasst die Zeit der Abfahrt wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000041",
        "display" : "Departure from target"
      },
      {
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/valueset-concept-comments",
          "valueString" : "Zeitpunkt, in dem das Team des Rettungsdienstes wieder voll einsatzbereit ist ausrückende Einheit erfasst die Zeit der vollen Einsatzbereitschaft wird (falls Schnittstelle zum Einsatzleitsystem vorhanden) technisch vom Einsatzleitsystem der Sanitätsnotrufzentrale geliefert, kann aber vom Rettungsdienst verändert werden"
        }],
        "code" : "1000042",
        "display" : "Operational readiness"
      },
      {
        "code" : "1000171",
        "display" : "Arrival time emergency doctor"
      },
      {
        "code" : "1000172",
        "display" : "Pick-up time emergency doctor"
      }]
    }]
  }
}

```
