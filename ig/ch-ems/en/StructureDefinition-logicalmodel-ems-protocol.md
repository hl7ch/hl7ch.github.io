# EMS Protocol - CH EMS (R4) v2.0.0

## Logical Model: EMS Protocol 

**Usages:**

* This Logical Model is not used by any profiles in this Specification

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-ems|current/StructureDefinition/StructureDefinition-logicalmodel-ems-protocol.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-logicalmodel-ems-protocol.csv), [Excel](../StructureDefinition-logicalmodel-ems-protocol.xlsx) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "logicalmodel-ems-protocol",
  "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
  "version" : "2.0.0",
  "name" : "LogicalModelEmsProtocol",
  "title" : "EMS Protocol",
  "status" : "active",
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
  "description" : "The logical model represents the Emergency Medical Service protocol as an abstract data model. The data elements defined in this model are mapped to the FHIR document structure.",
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
  "type" : "http://fhir.ch/ig/ch-ems/StructureDefinition/EMSProtocol",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Base",
  "derivation" : "specialization",
  "differential" : {
    "element" : [{
      "id" : "EMSProtocol",
      "path" : "EMSProtocol",
      "short" : "Emergency Medical Service protocol",
      "definition" : "The logical model represents the Emergency Medical Service protocol as an abstract data model. The data elements defined in this model are mapped to the FHIR document structure."
    },
    {
      "id" : "EMSProtocol.mission",
      "path" : "EMSProtocol.mission",
      "short" : "Mission",
      "definition" : "Mission",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.date",
      "path" : "EMSProtocol.mission.date",
      "short" : "Mission date",
      "definition" : "Mission date",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "date"
      }]
    },
    {
      "id" : "EMSProtocol.mission.mission",
      "path" : "EMSProtocol.mission.mission",
      "short" : "Mission of the emergency medical dispatch centre (SNZ) (who creates the protocol)",
      "definition" : "Mission of the emergency medical dispatch centre (SNZ) (who creates the protocol)",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.mission.number",
      "path" : "EMSProtocol.mission.mission.number",
      "short" : "Mission number",
      "definition" : "Mission number",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.mission.issuingOrganisation",
      "path" : "EMSProtocol.mission.mission.issuingOrganisation",
      "short" : "GLN (Global Location Number) of the dispatch centre that issued the mission number",
      "definition" : "GLN (Global Location Number) of the dispatch centre that issued the mission number",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.incident",
      "path" : "EMSProtocol.mission.incident",
      "short" : "Incident number assigned by the originating dispatch centre",
      "definition" : "Incident number assigned by the originating dispatch centre. All missions of one incident (e.g. with more than one patient, or handed over between organisations) carry the same incident number, so that the patients of the incident can be tracked.",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.incident.number",
      "path" : "EMSProtocol.mission.incident.number",
      "short" : "Incident number",
      "definition" : "Incident number",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.incident.issuingOrganisation",
      "path" : "EMSProtocol.mission.incident.issuingOrganisation",
      "short" : "GLN (Global Location Number) of the dispatch centre that issued the incident number",
      "definition" : "GLN (Global Location Number) of the dispatch centre that issued the incident number",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.type",
      "path" : "EMSProtocol.mission.type",
      "short" : "Mission type",
      "definition" : "Mission type",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Mission type",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-missionType"
      }
    },
    {
      "id" : "EMSProtocol.mission.transportReason",
      "path" : "EMSProtocol.mission.transportReason",
      "short" : "Transport reason",
      "definition" : "Transport reason",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Transport reason",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-transReason"
      }
    },
    {
      "id" : "EMSProtocol.mission.urgency",
      "path" : "EMSProtocol.mission.urgency",
      "short" : "Urgency",
      "definition" : "Urgency",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Urgency",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-urgency"
      }
    },
    {
      "id" : "EMSProtocol.mission.urgencyAdequacy",
      "path" : "EMSProtocol.mission.urgencyAdequacy",
      "short" : "Adequacy of the urgency",
      "definition" : "Adequacy of the urgency",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Adequacy of the urgency",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-urgency-adequate"
      }
    },
    {
      "id" : "EMSProtocol.mission.requestingOrganisation",
      "path" : "EMSProtocol.mission.requestingOrganisation",
      "short" : "Requesting organisation",
      "definition" : "Requesting organisation",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.requestingOrganisation.name",
      "path" : "EMSProtocol.mission.requestingOrganisation.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.requestingOrganisation.gln",
      "path" : "EMSProtocol.mission.requestingOrganisation.gln",
      "short" : "GLN (Global Location Number)",
      "definition" : "GLN (Global Location Number)",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation",
      "path" : "EMSProtocol.mission.respondingOrganisation",
      "short" : "Responding organisation",
      "definition" : "Responding organisation",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.name",
      "path" : "EMSProtocol.mission.respondingOrganisation.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.gln",
      "path" : "EMSProtocol.mission.respondingOrganisation.gln",
      "short" : "GLN (Global Location Number)",
      "definition" : "GLN (Global Location Number)",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team",
      "path" : "EMSProtocol.mission.respondingOrganisation.team",
      "short" : "Mission team",
      "definition" : "Mission team",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.name",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.gln",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.gln",
      "short" : "GLN (Global Location Number) of the responding organisation",
      "definition" : "GLN (Global Location Number) of the responding organisation",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member",
      "short" : "Team member",
      "definition" : "Team member",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.role",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.role",
      "short" : "Role",
      "definition" : "Role",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Role",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-teamRole"
      }
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.name",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.name.firstName",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.name.firstName",
      "short" : "First name",
      "definition" : "First name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.name.lastName",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.name.lastName",
      "short" : "Last name",
      "definition" : "Last name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.gln",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.gln",
      "short" : "Personal GLN (Global Location Number)",
      "definition" : "Personal GLN (Global Location Number)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.respondingOrganisation.team.member.formation",
      "path" : "EMSProtocol.mission.respondingOrganisation.team.member.formation",
      "short" : "Education",
      "definition" : "Education",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Education",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-formation"
      }
    },
    {
      "id" : "EMSProtocol.mission.location",
      "path" : "EMSProtocol.mission.location",
      "short" : "Mission location",
      "definition" : "Mission location",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.address",
      "path" : "EMSProtocol.mission.location.address",
      "short" : "Address",
      "definition" : "Address",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.address.street",
      "path" : "EMSProtocol.mission.location.address.street",
      "short" : "Street",
      "definition" : "Street",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.address.zipCode",
      "path" : "EMSProtocol.mission.location.address.zipCode",
      "short" : "Postal code",
      "definition" : "Postal code",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.address.city",
      "path" : "EMSProtocol.mission.location.address.city",
      "short" : "City",
      "definition" : "City",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.position",
      "path" : "EMSProtocol.mission.location.position",
      "short" : "Coordinates",
      "definition" : "Coordinates",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.position.longitude",
      "path" : "EMSProtocol.mission.location.position.longitude",
      "short" : "Longitude",
      "definition" : "Longitude",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "decimal"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.position.latitude",
      "path" : "EMSProtocol.mission.location.position.latitude",
      "short" : "Latitude",
      "definition" : "Latitude",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "decimal"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.name",
      "path" : "EMSProtocol.mission.location.name",
      "short" : "Location name",
      "definition" : "Location name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.location.type",
      "path" : "EMSProtocol.mission.location.type",
      "short" : "Location type",
      "definition" : "Location type",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Location type",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-locationType"
      }
    },
    {
      "id" : "EMSProtocol.mission.destination",
      "path" : "EMSProtocol.mission.destination",
      "short" : "Destination",
      "definition" : "Destination",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.address",
      "path" : "EMSProtocol.mission.destination.address",
      "short" : "Address",
      "definition" : "Address",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.address.street",
      "path" : "EMSProtocol.mission.destination.address.street",
      "short" : "Street",
      "definition" : "Street",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.address.zipCode",
      "path" : "EMSProtocol.mission.destination.address.zipCode",
      "short" : "Postal code",
      "definition" : "Postal code",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.address.city",
      "path" : "EMSProtocol.mission.destination.address.city",
      "short" : "City",
      "definition" : "City",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.position",
      "path" : "EMSProtocol.mission.destination.position",
      "short" : "Coordinates",
      "definition" : "Coordinates",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.position.longitude",
      "path" : "EMSProtocol.mission.destination.position.longitude",
      "short" : "Longitude",
      "definition" : "Longitude",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "decimal"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.position.latitude",
      "path" : "EMSProtocol.mission.destination.position.latitude",
      "short" : "Latitude",
      "definition" : "Latitude",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "decimal"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.name",
      "path" : "EMSProtocol.mission.destination.name",
      "short" : "Location name",
      "definition" : "Location name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.destination.type",
      "path" : "EMSProtocol.mission.destination.type",
      "short" : "Location type",
      "definition" : "Location type",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Location type",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-locationType"
      }
    },
    {
      "id" : "EMSProtocol.mission.destination.gln",
      "path" : "EMSProtocol.mission.destination.gln",
      "short" : "GLN (Global Location Number)",
      "definition" : "GLN (Global Location Number)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.mission.statusTime",
      "path" : "EMSProtocol.mission.statusTime",
      "short" : "Status time",
      "definition" : "Status time",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.statusTime.time",
      "path" : "EMSProtocol.mission.statusTime.time",
      "short" : "Point in time",
      "definition" : "Point in time",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "dateTime"
      }]
    },
    {
      "id" : "EMSProtocol.mission.statusTime.meaning",
      "path" : "EMSProtocol.mission.statusTime.meaning",
      "short" : "Meaning of the status time",
      "definition" : "Meaning of the status time",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Meaning of the status time",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-missionTimeRole"
      }
    },
    {
      "id" : "EMSProtocol.mission.valuablesPatient",
      "path" : "EMSProtocol.mission.valuablesPatient",
      "short" : "Valuables of the patient",
      "definition" : "Valuables of the patient",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Valuables of the patient",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-valType"
      }
    },
    {
      "id" : "EMSProtocol.mission.emergencyDoctorSystem",
      "path" : "EMSProtocol.mission.emergencyDoctorSystem",
      "short" : "Emergency doctor system",
      "definition" : "Emergency doctor system",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Emergency doctor system",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-emergDoctSystem"
      }
    },
    {
      "id" : "EMSProtocol.mission.violence",
      "path" : "EMSProtocol.mission.violence",
      "short" : "Violence against emergency services",
      "definition" : "Violence against emergency services",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.violence.offender",
      "path" : "EMSProtocol.mission.violence.offender",
      "short" : "Offender",
      "definition" : "Offender",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Offender",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-offender"
      }
    },
    {
      "id" : "EMSProtocol.mission.violence.form",
      "path" : "EMSProtocol.mission.violence.form",
      "short" : "Form of violence",
      "definition" : "Form of violence",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Form of violence",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-violenceForm"
      }
    },
    {
      "id" : "EMSProtocol.mission.violence.result",
      "path" : "EMSProtocol.mission.violence.result",
      "short" : "Consequences of violence",
      "definition" : "Consequences of violence",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Consequences of violence",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-violenceResult"
      }
    },
    {
      "id" : "EMSProtocol.mission.precautionsInfection",
      "path" : "EMSProtocol.mission.precautionsInfection",
      "short" : "Precautions for personnel during infectious missions/transports",
      "definition" : "Precautions for personnel during infectious missions/transports",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Precautions for personnel during infectious missions/transports",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-InfectPersPrecaution"
      }
    },
    {
      "id" : "EMSProtocol.mission.transportation",
      "path" : "EMSProtocol.mission.transportation",
      "short" : "Transportation",
      "definition" : "Transportation",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.transportation.bedding",
      "path" : "EMSProtocol.mission.transportation.bedding",
      "short" : "Bedding",
      "definition" : "Bedding",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Bedding",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-bedding"
      }
    },
    {
      "id" : "EMSProtocol.mission.transportation.recoveryAid",
      "path" : "EMSProtocol.mission.transportation.recoveryAid",
      "short" : "Recovery aid",
      "definition" : "Recovery aid",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Recovery aid",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-actRecovAid"
      }
    },
    {
      "id" : "EMSProtocol.mission.ambulance",
      "path" : "EMSProtocol.mission.ambulance",
      "short" : "Ambulance",
      "definition" : "Ambulance",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.ambulance.type",
      "path" : "EMSProtocol.mission.ambulance.type",
      "short" : "Type",
      "definition" : "Type",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Type",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-ambulanceType"
      }
    },
    {
      "id" : "EMSProtocol.mission.ambulance.disinfection",
      "path" : "EMSProtocol.mission.ambulance.disinfection",
      "short" : "Disinfection",
      "definition" : "Disinfection",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Disinfection",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-transDisinfection"
      }
    },
    {
      "id" : "EMSProtocol.mission.device",
      "path" : "EMSProtocol.mission.device",
      "short" : "Aid",
      "definition" : "Aid",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.mission.device.name",
      "path" : "EMSProtocol.mission.device.name",
      "short" : "Designation",
      "definition" : "Designation",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.mission.device.owner",
      "path" : "EMSProtocol.mission.device.owner",
      "short" : "Owner",
      "definition" : "Owner",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Owner",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-actRespiOwner"
      }
    },
    {
      "id" : "EMSProtocol.patient",
      "path" : "EMSProtocol.patient",
      "short" : "Patient",
      "definition" : "Patient",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.patient.name",
      "path" : "EMSProtocol.patient.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.patient.name.firstName",
      "path" : "EMSProtocol.patient.name.firstName",
      "short" : "First name",
      "definition" : "First name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.name.lastName",
      "path" : "EMSProtocol.patient.name.lastName",
      "short" : "Last name",
      "definition" : "Last name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.placeOfOrigin",
      "path" : "EMSProtocol.patient.placeOfOrigin",
      "short" : "Place of origin",
      "definition" : "Place of origin",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.citizenship",
      "path" : "EMSProtocol.patient.citizenship",
      "short" : "Citizenship",
      "definition" : "Citizenship",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.birthDate",
      "path" : "EMSProtocol.patient.birthDate",
      "short" : "Date of birth",
      "definition" : "Date of birth",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "date"
      }]
    },
    {
      "id" : "EMSProtocol.patient.gender",
      "path" : "EMSProtocol.patient.gender",
      "short" : "Administrative gender",
      "definition" : "Administrative gender",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "code"
      }],
      "binding" : {
        "strength" : "required",
        "description" : "Administrative gender",
        "valueSet" : "http://hl7.org/fhir/ValueSet/administrative-gender"
      }
    },
    {
      "id" : "EMSProtocol.patient.insurance",
      "path" : "EMSProtocol.patient.insurance",
      "short" : "Health insurance",
      "definition" : "Health insurance",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.insuranceCardNumber",
      "path" : "EMSProtocol.patient.insuranceCardNumber",
      "short" : "Insurance card number (VeKa)",
      "definition" : "Insurance card number (VeKa)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.patient.oasiNumber",
      "path" : "EMSProtocol.patient.oasiNumber",
      "short" : "OASI number (AHVN13)",
      "definition" : "OASI number (AHVN13)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.patient.plsId",
      "path" : "EMSProtocol.patient.plsId",
      "short" : "PLS-ID (patient guidance system)",
      "definition" : "PLS-ID (patient guidance system)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.patient.identification",
      "path" : "EMSProtocol.patient.identification",
      "short" : "Identification of the patient",
      "definition" : "Identification of the patient",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.patient.identification.medium",
      "path" : "EMSProtocol.patient.identification.medium",
      "short" : "Identification medium",
      "definition" : "Identification medium",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Identification medium",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-idMedium"
      }
    },
    {
      "id" : "EMSProtocol.patient.identification.source",
      "path" : "EMSProtocol.patient.identification.source",
      "short" : "Identification source",
      "definition" : "Identification source",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Identification source",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-idSource"
      }
    },
    {
      "id" : "EMSProtocol.patient.address",
      "path" : "EMSProtocol.patient.address",
      "short" : "Address",
      "definition" : "Address",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.patient.address.street",
      "path" : "EMSProtocol.patient.address.street",
      "short" : "Street",
      "definition" : "Street",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.address.zipCode",
      "path" : "EMSProtocol.patient.address.zipCode",
      "short" : "Postal code",
      "definition" : "Postal code",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.patient.address.city",
      "path" : "EMSProtocol.patient.address.city",
      "short" : "City",
      "definition" : "City",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.administrative",
      "path" : "EMSProtocol.administrative",
      "short" : "Administrative",
      "definition" : "Administrative",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.administrative.involvedParticipant",
      "path" : "EMSProtocol.administrative.involvedParticipant",
      "short" : "Involved participant",
      "definition" : "Involved participant",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.administrative.involvedParticipant.role",
      "path" : "EMSProtocol.administrative.involvedParticipant.role",
      "short" : "Role",
      "definition" : "Role",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Role",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-personRole"
      }
    },
    {
      "id" : "EMSProtocol.administrative.involvedParticipant.name",
      "path" : "EMSProtocol.administrative.involvedParticipant.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.administrative.involvedParticipant.name.firstName",
      "path" : "EMSProtocol.administrative.involvedParticipant.name.firstName",
      "short" : "First name",
      "definition" : "First name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.administrative.involvedParticipant.name.lastName",
      "path" : "EMSProtocol.administrative.involvedParticipant.name.lastName",
      "short" : "Last name",
      "definition" : "Last name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.pretreatment",
      "path" : "EMSProtocol.pretreatment",
      "short" : "Pretreatment",
      "definition" : "Pretreatment",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.pretreatment.type",
      "path" : "EMSProtocol.pretreatment.type",
      "short" : "Type of treatment",
      "definition" : "Type of treatment",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Type of treatment",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-preTreatType"
      }
    },
    {
      "id" : "EMSProtocol.pretreatment.performer",
      "path" : "EMSProtocol.pretreatment.performer",
      "short" : "Performer of the pretreatment",
      "definition" : "Performer of the pretreatment",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Performer of the pretreatment",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-preTreatment"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis",
      "path" : "EMSProtocol.anamnesis",
      "short" : "Anamnesis",
      "definition" : "Anamnesis",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.event",
      "path" : "EMSProtocol.anamnesis.event",
      "short" : "Event",
      "definition" : "Event",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.event.code",
      "path" : "EMSProtocol.anamnesis.event.code",
      "short" : "Event coded",
      "definition" : "Event coded",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Event coded",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-event"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis.event.freeText",
      "path" : "EMSProtocol.anamnesis.event.freeText",
      "short" : "Event free text",
      "definition" : "Event free text",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.symptom",
      "path" : "EMSProtocol.anamnesis.symptom",
      "short" : "Symptom",
      "definition" : "Symptom",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.symptom.code",
      "path" : "EMSProtocol.anamnesis.symptom.code",
      "short" : "Symptom coded",
      "definition" : "Symptom coded",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Symptom coded",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-symptom"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis.symptom.freeText",
      "path" : "EMSProtocol.anamnesis.symptom.freeText",
      "short" : "Symptom free text",
      "definition" : "Symptom free text",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.allergyIntolerance",
      "path" : "EMSProtocol.anamnesis.allergyIntolerance",
      "short" : "Allergy / intolerance",
      "definition" : "Allergy / intolerance",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.allergyIntolerance.type",
      "path" : "EMSProtocol.anamnesis.allergyIntolerance.type",
      "short" : "Differentiation allergy / intolerance (if known)",
      "definition" : "Differentiation allergy / intolerance (if known)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "code"
      }],
      "binding" : {
        "strength" : "required",
        "description" : "Differentiation allergy / intolerance (if known)",
        "valueSet" : "http://hl7.org/fhir/ValueSet/allergy-intolerance-type"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis.allergyIntolerance.code",
      "path" : "EMSProtocol.anamnesis.allergyIntolerance.code",
      "short" : "Allergy / intolerance coded",
      "definition" : "Allergy / intolerance coded",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Allergy / intolerance coded",
        "valueSet" : "http://fhir.ch/ig/ch-allergyintolerance/ValueSet/CHAllergyIntoleranceValueSet"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement",
      "path" : "EMSProtocol.anamnesis.medicationStatement",
      "short" : "Current medication",
      "definition" : "Current medication",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication",
      "short" : "Medication",
      "definition" : "Medication",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication.product",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication.product",
      "short" : "Product",
      "definition" : "Product",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication.product.gtin",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication.product.gtin",
      "short" : "GTIN (Global Trade Item Number (GS1)) for Swiss products",
      "definition" : "GTIN (Global Trade Item Number (GS1)) for Swiss products",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Coding"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication.product.atc",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication.product.atc",
      "short" : "ATC (Anatomical Therapeutic Chemical Classification) for foreign products",
      "definition" : "ATC (Anatomical Therapeutic Chemical Classification) for foreign products",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Coding"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication.product.freeText",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication.product.freeText",
      "short" : "Product name",
      "definition" : "Product name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.medication.ingredient",
      "path" : "EMSProtocol.anamnesis.medicationStatement.medication.ingredient",
      "short" : "Active ingredient",
      "definition" : "Active ingredient",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "preferred",
        "description" : "Active ingredient",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/ActivePharmaceuticalIngredient"
      }
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.dosePerUnit",
      "path" : "EMSProtocol.anamnesis.medicationStatement.dosePerUnit",
      "short" : "Dose per unit",
      "definition" : "Dose per unit",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Quantity"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.dosage",
      "path" : "EMSProtocol.anamnesis.medicationStatement.dosage",
      "short" : "Dosage",
      "definition" : "Dosage",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.dosage.scheme",
      "path" : "EMSProtocol.anamnesis.medicationStatement.dosage.scheme",
      "short" : "1-1-1-1 scheme",
      "definition" : "1-1-1-1 scheme",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.dosage.freeText",
      "path" : "EMSProtocol.anamnesis.medicationStatement.dosage.freeText",
      "short" : "Free text instruction",
      "definition" : "Free text instruction",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.asNeeded",
      "path" : "EMSProtocol.anamnesis.medicationStatement.asNeeded",
      "short" : "Reserve medication (as needed)",
      "definition" : "Reserve medication (as needed)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "boolean"
      }]
    },
    {
      "id" : "EMSProtocol.anamnesis.medicationStatement.reason",
      "path" : "EMSProtocol.anamnesis.medicationStatement.reason",
      "short" : "Reason for treatment",
      "definition" : "Reason for treatment",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.findings",
      "path" : "EMSProtocol.findings",
      "short" : "Findings",
      "definition" : "Findings",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.time",
      "path" : "EMSProtocol.findings.time",
      "short" : "Point in time",
      "definition" : "Point in time",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "dateTime"
      }]
    },
    {
      "id" : "EMSProtocol.findings.airway",
      "path" : "EMSProtocol.findings.airway",
      "short" : "A: Airway",
      "definition" : "A: Airway",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.airway.respiratoryStatus",
      "path" : "EMSProtocol.findings.airway.respiratoryStatus",
      "short" : "Status of the airway",
      "definition" : "Status of the airway",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Status of the airway",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-findingsAirway"
      }
    },
    {
      "id" : "EMSProtocol.findings.breathing",
      "path" : "EMSProtocol.findings.breathing",
      "short" : "B: Breathing",
      "definition" : "B: Breathing",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.breathing.respiratoryFunction",
      "path" : "EMSProtocol.findings.breathing.respiratoryFunction",
      "short" : "Status of the breathing",
      "definition" : "Status of the breathing",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Status of the breathing",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-respirationObservation"
      }
    },
    {
      "id" : "EMSProtocol.findings.circulation",
      "path" : "EMSProtocol.findings.circulation",
      "short" : "C: Circulation",
      "definition" : "C: Circulation",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.cardiacArrest",
      "path" : "EMSProtocol.findings.circulation.cardiacArrest",
      "short" : "Cardiac arrest",
      "definition" : "Cardiac arrest",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "boolean"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.heartRate",
      "path" : "EMSProtocol.findings.circulation.heartRate",
      "short" : "Heart rate",
      "definition" : "Heart rate",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.heartRate.rate",
      "path" : "EMSProtocol.findings.circulation.heartRate.rate",
      "short" : "Number of heart beats per minute",
      "definition" : "Number of heart beats per minute",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Quantity"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.heartRate.arrhythmia",
      "path" : "EMSProtocol.findings.circulation.heartRate.arrhythmia",
      "short" : "Arrhythmia",
      "definition" : "Arrhythmia",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Arrhythmia",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-pulesResult"
      }
    },
    {
      "id" : "EMSProtocol.findings.circulation.heartRate.intensity",
      "path" : "EMSProtocol.findings.circulation.heartRate.intensity",
      "short" : "Intensity",
      "definition" : "Intensity",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Intensity",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-intensity"
      }
    },
    {
      "id" : "EMSProtocol.findings.circulation.heartRate.measurementMethod",
      "path" : "EMSProtocol.findings.circulation.heartRate.measurementMethod",
      "short" : "Measurement method",
      "definition" : "Measurement method",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Measurement method",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-pulseMethod"
      }
    },
    {
      "id" : "EMSProtocol.findings.circulation.bloodPressure",
      "path" : "EMSProtocol.findings.circulation.bloodPressure",
      "short" : "Blood pressure",
      "definition" : "Blood pressure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.bloodPressure.systolic",
      "path" : "EMSProtocol.findings.circulation.bloodPressure.systolic",
      "short" : "Systolic blood pressure",
      "definition" : "Systolic blood pressure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Quantity"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.bloodPressure.diastolic",
      "path" : "EMSProtocol.findings.circulation.bloodPressure.diastolic",
      "short" : "Diastolic blood pressure",
      "definition" : "Diastolic blood pressure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Quantity"
      }]
    },
    {
      "id" : "EMSProtocol.findings.circulation.bloodPressure.measurementMethod",
      "path" : "EMSProtocol.findings.circulation.bloodPressure.measurementMethod",
      "short" : "Measurement method",
      "definition" : "Measurement method",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Measurement method",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-pressureMethod"
      }
    },
    {
      "id" : "EMSProtocol.findings.circulation.bloodPressure.bodySite",
      "path" : "EMSProtocol.findings.circulation.bloodPressure.bodySite",
      "short" : "Body site",
      "definition" : "Body site",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "example",
        "description" : "Body site",
        "valueSet" : "http://hl7.org/fhir/ValueSet/body-site"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability",
      "path" : "EMSProtocol.findings.disability",
      "short" : "D: Disability (neurological deficit)",
      "definition" : "D: Disability (neurological deficit)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs",
      "path" : "EMSProtocol.findings.disability.gcs",
      "short" : "Glasgow Coma Scale (GCS)",
      "definition" : "Glasgow Coma Scale (GCS)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.total",
      "path" : "EMSProtocol.findings.disability.gcs.total",
      "short" : "Total score",
      "definition" : "Total score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.eyeOpening",
      "path" : "EMSProtocol.findings.disability.gcs.eyeOpening",
      "short" : "Eye opening",
      "definition" : "Eye opening",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.eyeOpening.score",
      "path" : "EMSProtocol.findings.disability.gcs.eyeOpening.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.eyeOpening.description",
      "path" : "EMSProtocol.findings.disability.gcs.eyeOpening.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcs-augenoeffnung"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.verbalResponse",
      "path" : "EMSProtocol.findings.disability.gcs.verbalResponse",
      "short" : "Verbal response",
      "definition" : "Verbal response",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.verbalResponse.score",
      "path" : "EMSProtocol.findings.disability.gcs.verbalResponse.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.verbalResponse.description",
      "path" : "EMSProtocol.findings.disability.gcs.verbalResponse.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcsVerbal"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.motorResponse",
      "path" : "EMSProtocol.findings.disability.gcs.motorResponse",
      "short" : "Motor response",
      "definition" : "Motor response",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.motorResponse.score",
      "path" : "EMSProtocol.findings.disability.gcs.motorResponse.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.gcs.motorResponse.description",
      "path" : "EMSProtocol.findings.disability.gcs.motorResponse.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcsMotoric"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.levelOfResponsiveness",
      "path" : "EMSProtocol.findings.disability.levelOfResponsiveness",
      "short" : "Level of responsiveness according to the AVPU scheme",
      "definition" : "Level of responsiveness according to the AVPU scheme",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Level of responsiveness according to the AVPU scheme",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-vigilanzAvpu"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.pupilShape",
      "path" : "EMSProtocol.findings.disability.pupilShape",
      "short" : "Pupil shape",
      "definition" : "Pupil shape",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Pupil shape",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-eyeForm"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.pupilSize",
      "path" : "EMSProtocol.findings.disability.pupilSize",
      "short" : "Pupil size",
      "definition" : "Pupil size",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Pupil size",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-size"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast",
      "path" : "EMSProtocol.findings.disability.fast",
      "short" : "Stroke assessment using the FAST test",
      "definition" : "Stroke assessment using the FAST test",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.face",
      "path" : "EMSProtocol.findings.disability.fast.face",
      "short" : "F: Face drooping",
      "definition" : "F: Face drooping",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "F: Face drooping",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-yesNoUnknown"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.faceLaterality",
      "path" : "EMSProtocol.findings.disability.fast.faceLaterality",
      "short" : "F: Affected side",
      "definition" : "F: Affected side",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Affected side",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-laterality"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.arm",
      "path" : "EMSProtocol.findings.disability.fast.arm",
      "short" : "A: Arm weakness",
      "definition" : "A: Arm weakness",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "A: Arm weakness",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-yesNoUnknown"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.armLaterality",
      "path" : "EMSProtocol.findings.disability.fast.armLaterality",
      "short" : "A: Affected side",
      "definition" : "A: Affected side",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Affected side",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-laterality"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.speech",
      "path" : "EMSProtocol.findings.disability.fast.speech",
      "short" : "S: Speech difficulty",
      "definition" : "S: Speech difficulty",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "S: Speech difficulty",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-yesNoUnknown"
      }
    },
    {
      "id" : "EMSProtocol.findings.disability.fast.time",
      "path" : "EMSProtocol.findings.disability.fast.time",
      "short" : "T: Time",
      "definition" : "T: Time",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "dateTime"
      }]
    },
    {
      "id" : "EMSProtocol.findings.exposure",
      "path" : "EMSProtocol.findings.exposure",
      "short" : "E: Exposure",
      "definition" : "E: Exposure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.findings.exposure.heat",
      "path" : "EMSProtocol.findings.exposure.heat",
      "short" : "Heat exposure",
      "definition" : "Heat exposure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Heat exposure",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-heatExposure"
      }
    },
    {
      "id" : "EMSProtocol.findings.exposure.cold",
      "path" : "EMSProtocol.findings.exposure.cold",
      "short" : "Cold exposure",
      "definition" : "Cold exposure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Cold exposure",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-coldExposure"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis",
      "path" : "EMSProtocol.diagnosis",
      "short" : "Diagnosis",
      "definition" : "Diagnosis",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.type",
      "path" : "EMSProtocol.diagnosis.type",
      "short" : "Diagnosis type",
      "definition" : "Diagnosis type",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Diagnosis type",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-diagType"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis.author",
      "path" : "EMSProtocol.diagnosis.author",
      "short" : "Author of the diagnosis",
      "definition" : "Author of the diagnosis",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.author.name",
      "path" : "EMSProtocol.diagnosis.author.name",
      "short" : "Name",
      "definition" : "Name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.author.name.firstName",
      "path" : "EMSProtocol.diagnosis.author.name.firstName",
      "short" : "First name",
      "definition" : "First name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.author.name.lastName",
      "path" : "EMSProtocol.diagnosis.author.name.lastName",
      "short" : "Last name",
      "definition" : "Last name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.author.gln",
      "path" : "EMSProtocol.diagnosis.author.gln",
      "short" : "GLN (Global Location Number)",
      "definition" : "GLN (Global Location Number)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Identifier"
      }]
    },
    {
      "id" : "EMSProtocol.diagnosis.author.formation",
      "path" : "EMSProtocol.diagnosis.author.formation",
      "short" : "Education",
      "definition" : "Education",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Education",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-formation"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis.ivrDiagnosis",
      "path" : "EMSProtocol.diagnosis.ivrDiagnosis",
      "short" : "Diagnosis according to the IVR diagnosis list",
      "definition" : "Diagnosis according to the IVR diagnosis list",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "IVR diagnosis",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-diagnosis"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis.bodyRegion",
      "path" : "EMSProtocol.diagnosis.bodyRegion",
      "short" : "Body region of the injury",
      "definition" : "Body region of the injury",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Body region",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-bodyRegion"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis.laterality",
      "path" : "EMSProtocol.diagnosis.laterality",
      "short" : "Side of the body region of the injury",
      "definition" : "Side of the body region of the injury",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Affected side",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-laterality"
      }
    },
    {
      "id" : "EMSProtocol.diagnosis.icd10",
      "path" : "EMSProtocol.diagnosis.icd10",
      "short" : "ICD-10 code",
      "definition" : "ICD-10 code",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }]
    },
    {
      "id" : "EMSProtocol.procedures",
      "path" : "EMSProtocol.procedures",
      "short" : "Procedures",
      "definition" : "Procedures",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration",
      "path" : "EMSProtocol.procedures.medicationAdministration",
      "short" : "Medication administration",
      "definition" : "Medication administration",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication",
      "short" : "Medication",
      "definition" : "Medication",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.product",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.product",
      "short" : "Product",
      "definition" : "Product",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.product.gtin",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.product.gtin",
      "short" : "GTIN (Global Trade Item Number (GS1)) for Swiss products",
      "definition" : "GTIN (Global Trade Item Number (GS1)) for Swiss products",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Coding"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.product.atc",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.product.atc",
      "short" : "ATC (Anatomical Therapeutic Chemical Classification) for foreign products",
      "definition" : "ATC (Anatomical Therapeutic Chemical Classification) for foreign products",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Coding"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.product.freeText",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.product.freeText",
      "short" : "Product name",
      "definition" : "Product name",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.ingredient",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.ingredient",
      "short" : "Active ingredient",
      "definition" : "Active ingredient",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "preferred",
        "description" : "Active ingredient",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/ActivePharmaceuticalIngredient"
      }
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.galenicForm",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.galenicForm",
      "short" : "Galenic form",
      "definition" : "Galenic form",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "preferred",
        "description" : "Galenic form",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/edqm-pharmaceuticaldoseform"
      }
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.medication.packageSize",
      "path" : "EMSProtocol.procedures.medicationAdministration.medication.packageSize",
      "short" : "Package size",
      "definition" : "Package size",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.dose",
      "path" : "EMSProtocol.procedures.medicationAdministration.dose",
      "short" : "Dose",
      "definition" : "Dose",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Quantity"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.timing",
      "path" : "EMSProtocol.procedures.medicationAdministration.timing",
      "short" : "Timing of the administration",
      "definition" : "Timing of the administration",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.timing.time",
      "path" : "EMSProtocol.procedures.medicationAdministration.timing.time",
      "short" : "Point in time of the administration",
      "definition" : "Point in time of the administration",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "dateTime"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.timing.period",
      "path" : "EMSProtocol.procedures.medicationAdministration.timing.period",
      "short" : "Period of the administration",
      "definition" : "Period of the administration",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "Period"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.routeOfAdministration",
      "path" : "EMSProtocol.procedures.medicationAdministration.routeOfAdministration",
      "short" : "Route of administration",
      "definition" : "Route of administration",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "preferred",
        "description" : "Route of administration",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/edqm-routeofadministration"
      }
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.methodOfAdministration",
      "path" : "EMSProtocol.procedures.medicationAdministration.methodOfAdministration",
      "short" : "Method of administration",
      "definition" : "Method of administration",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "preferred",
        "description" : "Method of administration",
        "valueSet" : "http://fhir.ch/ig/ch-term/ValueSet/edqm-administrationmethod"
      }
    },
    {
      "id" : "EMSProtocol.procedures.medicationAdministration.reason",
      "path" : "EMSProtocol.procedures.medicationAdministration.reason",
      "short" : "Reason for treatment",
      "definition" : "Reason for treatment",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.woundTreatment",
      "path" : "EMSProtocol.procedures.woundTreatment",
      "short" : "Wound treatment",
      "definition" : "Wound treatment",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Wound treatment",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-woundTreat"
      }
    },
    {
      "id" : "EMSProtocol.procedures.airway",
      "path" : "EMSProtocol.procedures.airway",
      "short" : "A: Airway",
      "definition" : "A: Airway",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.airway.intervention",
      "path" : "EMSProtocol.procedures.airway.intervention",
      "short" : "Airway intervention",
      "definition" : "Airway intervention",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Airway intervention",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-procAirType"
      }
    },
    {
      "id" : "EMSProtocol.procedures.breathing",
      "path" : "EMSProtocol.procedures.breathing",
      "short" : "B: Breathing",
      "definition" : "B: Breathing",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.breathing.intervention",
      "path" : "EMSProtocol.procedures.breathing.intervention",
      "short" : "Ventilation",
      "definition" : "Ventilation",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Ventilation",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-ventilation"
      }
    },
    {
      "id" : "EMSProtocol.procedures.circulation",
      "path" : "EMSProtocol.procedures.circulation",
      "short" : "C: Circulation",
      "definition" : "C: Circulation",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.circulation.intervention",
      "path" : "EMSProtocol.procedures.circulation.intervention",
      "short" : "Intervention for circulatory problems",
      "definition" : "Intervention for circulatory problems",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.disability",
      "path" : "EMSProtocol.procedures.disability",
      "short" : "D: Disability (neurological deficit)",
      "definition" : "D: Disability (neurological deficit)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.disability.intervention",
      "path" : "EMSProtocol.procedures.disability.intervention",
      "short" : "Intervention for neurological impairment",
      "definition" : "Intervention for neurological impairment",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.exposure",
      "path" : "EMSProtocol.procedures.exposure",
      "short" : "E: Exposure",
      "definition" : "E: Exposure",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.procedures.exposure.intervention",
      "path" : "EMSProtocol.procedures.exposure.intervention",
      "short" : "Intervention for exposure",
      "definition" : "Intervention for exposure",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "CodeableConcept"
      }]
    },
    {
      "id" : "EMSProtocol.eventOfDeath",
      "path" : "EMSProtocol.eventOfDeath",
      "short" : "Event of death",
      "definition" : "Event of death",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.eventOfDeath.deathManner",
      "path" : "EMSProtocol.eventOfDeath.deathManner",
      "short" : "Manner of death",
      "definition" : "Manner of death",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Manner of death",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-deathManner"
      }
    },
    {
      "id" : "EMSProtocol.transport",
      "path" : "EMSProtocol.transport",
      "short" : "Transport",
      "definition" : "Transport",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "EMSProtocol.handover",
      "path" : "EMSProtocol.handover",
      "short" : "Handover",
      "definition" : "Handover",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.priority",
      "path" : "EMSProtocol.handover.priority",
      "short" : "Priority",
      "definition" : "Priority",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Priority",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-hospitalPriority"
      }
    },
    {
      "id" : "EMSProtocol.handover.conditionChange",
      "path" : "EMSProtocol.handover.conditionChange",
      "short" : "Change of condition",
      "definition" : "Change of condition",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Change of condition",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-result"
      }
    },
    {
      "id" : "EMSProtocol.handover.injurySeverity",
      "path" : "EMSProtocol.handover.injurySeverity",
      "short" : "Injury severity according to the NACA score",
      "definition" : "Injury severity according to the NACA score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Injury severity according to the NACA score",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-NACA"
      }
    },
    {
      "id" : "EMSProtocol.handover.gcs",
      "path" : "EMSProtocol.handover.gcs",
      "short" : "Glasgow Coma Scale (GCS)",
      "definition" : "Glasgow Coma Scale (GCS)",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.total",
      "path" : "EMSProtocol.handover.gcs.total",
      "short" : "Total score",
      "definition" : "Total score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.eyeOpening",
      "path" : "EMSProtocol.handover.gcs.eyeOpening",
      "short" : "Eye opening",
      "definition" : "Eye opening",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.eyeOpening.score",
      "path" : "EMSProtocol.handover.gcs.eyeOpening.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.eyeOpening.description",
      "path" : "EMSProtocol.handover.gcs.eyeOpening.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcs-augenoeffnung"
      }
    },
    {
      "id" : "EMSProtocol.handover.gcs.verbalResponse",
      "path" : "EMSProtocol.handover.gcs.verbalResponse",
      "short" : "Verbal response",
      "definition" : "Verbal response",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.verbalResponse.score",
      "path" : "EMSProtocol.handover.gcs.verbalResponse.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.verbalResponse.description",
      "path" : "EMSProtocol.handover.gcs.verbalResponse.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcsVerbal"
      }
    },
    {
      "id" : "EMSProtocol.handover.gcs.motorResponse",
      "path" : "EMSProtocol.handover.gcs.motorResponse",
      "short" : "Motor response",
      "definition" : "Motor response",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.motorResponse.score",
      "path" : "EMSProtocol.handover.gcs.motorResponse.score",
      "short" : "Score",
      "definition" : "Score",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "integer"
      }]
    },
    {
      "id" : "EMSProtocol.handover.gcs.motorResponse.description",
      "path" : "EMSProtocol.handover.gcs.motorResponse.description",
      "short" : "Description",
      "definition" : "Description",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "extensible",
        "description" : "Description",
        "valueSet" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-gcsMotoric"
      }
    },
    {
      "id" : "EMSProtocol.handover.recipient",
      "path" : "EMSProtocol.handover.recipient",
      "short" : "Handover to",
      "definition" : "Handover to",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "BackboneElement"
      }]
    },
    {
      "id" : "EMSProtocol.handover.recipient.organisation",
      "path" : "EMSProtocol.handover.recipient.organisation",
      "short" : "Organisation (destination)",
      "definition" : "Organisation (destination)",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "Organization"
      }]
    },
    {
      "id" : "EMSProtocol.handover.recipient.practitioner",
      "path" : "EMSProtocol.handover.recipient.practitioner",
      "short" : "Responsible person",
      "definition" : "Responsible person",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "Practitioner"
      }]
    },
    {
      "id" : "EMSProtocol.annotation",
      "path" : "EMSProtocol.annotation",
      "short" : "Remarks",
      "definition" : "Remarks",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    }]
  }
}

```
