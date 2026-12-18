# Appointment Status - CH ORF (R4) v3.0.3

## ValueSet: Appointment Status 

 **References** 

* [CH ORF Appointment](StructureDefinition-ch-orf-appointment.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-orf-vs-appointmentstatus",
  "url" : "http://fhir.ch/ig/ch-orf/ValueSet/ch-orf-vs-appointmentstatus",
  "version" : "3.0.3",
  "name" : "ChOrfAppointmentStatus",
  "title" : "Appointment Status",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:29:18+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value Set for CH ORF Appointment Status",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://hl7.org/fhir/appointmentstatus",
      "version" : "4.0.1",
      "concept" : [{
        "code" : "proposed"
      },
      {
        "code" : "pending"
      },
      {
        "code" : "booked"
      }]
    }]
  }
}

```
