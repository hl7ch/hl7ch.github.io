# Profiles - CH EMS (R4) v2.0.1

## Profiles

### Resource Profiles

* [CH EMS AllergyIntolerance](StructureDefinition-ch-ems-allergyintolerance.md) 
This profile constrains the AllergyIntolerance resource for representing the allergies and intolerances. 

* [CH EMS Composition](StructureDefinition-ch-ems-composition.md) 
This profile constrains the Composition resource for representing the first entry in the CH EMS Document. 

* [CH EMS Coverage](StructureDefinition-ch-ems-coverage.md) 
This profile constrains the Coverage resource for representing the insurance information of the patient. 

* [CH EMS Device](StructureDefinition-ch-ems-device.md) 
This profile constrains the Device resource for representing aids and their owner. 

* [CH EMS Document](StructureDefinition-ch-ems-document.md) 
This profile constrains the Bundle resource for representing the emergency medical service protocol. 

* [CH EMS Encounter](StructureDefinition-ch-ems-encounter.md) 
This profile constrains the Encounter resource for representing the mission with its details. 

* [CH EMS Location: Ambulance](StructureDefinition-ch-ems-location-ambulance.md) 
This profile constrains the Location resource for representing the ambulance with its type. 

* [CH EMS Location: Location and Destination](StructureDefinition-ch-ems-location-locationdestination.md) 
This profile constrains the Location resource for representing the location and the destination of the mission, either as physical location (address) or geographic location (position). 

* [CH EMS Medication](StructureDefinition-ch-ems-medication.md) 
This profile constrains the Medication resource for representing the medication for the purpose of making statements about use and administering. 

* [CH EMS MedicationAdministration](StructureDefinition-ch-ems-medicationadministration.md) 
This profile constrains the MedicationAdministration resource for representing an administration of a medication to a patient. 

* [CH EMS MedicationStatement](StructureDefinition-ch-ems-medicationstatement.md) 
This profile constrains the MedicationStatement resource for representing a record of a medication that is being consumed by a patient. 

* [CH EMS Observation (Base)](StructureDefinition-ch-ems-observation.md) 
This abstract profile constrains the Observation resource to define the requirements for all specialized CH EMS Observation profiles. It is not intended to be instantiated directly. 

* [CH EMS Observation: AVPU](StructureDefinition-ch-ems-observation-avpu.md) 
This profile constrains the Observation resource for representing the level of responsiveness according to the AVPU (alert, voice, pain, unresponsive) scheme. 

* [CH EMS Observation: Airways](StructureDefinition-ch-ems-observation-airways.md) 
This profile constrains the Observation resource for representing the findings of the airways. 

* [CH EMS Observation: Anamnesis Event](StructureDefinition-ch-ems-observation-anamnesisevent.md) 
This profile constrains the Observation resource for representing the anamnestic event description. 

* [CH EMS Observation: Anamnesis Symptom](StructureDefinition-ch-ems-observation-anamnesissymptom.md) 
This profile constrains the Observation resource for representing the anamnestic symptom description. 

* [CH EMS Observation: Blood Pressure](StructureDefinition-ch-ems-observation-bloodpressure.md) 
This profile constrains the Observation resource for representing the blood pressure (systolic and diastolic), incl. method. 

* [CH EMS Observation: Breathing](StructureDefinition-ch-ems-observation-breathing.md) 
This profile constrains the Observation resource for representing the findings of the breathing. 

* [CH EMS Observation: Cardiac Arrest](StructureDefinition-ch-ems-observation-cardiacarrest.md) 
This profile constrains the Observation resource for representing or a cardiac arrest. 

* [CH EMS Observation: Cold Exposure](StructureDefinition-ch-ems-observation-coldexposure.md) 
This profile constrains the Observation resource for representing the degree of frostbite through cold exposure. 

* [CH EMS Observation: Condition Change](StructureDefinition-ch-ems-observation-conditionchange.md) 
This profile constrains the Observation resource for representing the change of condition when the patient is handed over. 

* [CH EMS Observation: Death Manner](StructureDefinition-ch-ems-observation-deathmanner.md) 
This profile constrains the Observation resource for representing the manner of death. 

* [CH EMS Observation: Diagnosis](StructureDefinition-ch-ems-observation-diagnosis.md) 
This profile constrains the Observation resource for representing the diagnosis; as a probable diagnosis, differential diagnosis, etc. The diagnosis is coded according to the IVR diagnosis list and/or with an ICD-10 code. For an injury, the body region is recorded in `bodySite`, with the side of the body as extension; an injury of several body regions is represented by one Observation per body region. 

* [CH EMS Observation: GCS](StructureDefinition-ch-ems-observation-gcs.md) 
This profile constrains the Observation resource for representing the GCS (Glasgow Coma Scale). 

* [CH EMS Observation: Heart Rate](StructureDefinition-ch-ems-observation-heartrate.md) 
This profile constrains the Observation resource for representing the heart rate, incl. interpretation and method. 

* [CH EMS Observation: Heat Exposure](StructureDefinition-ch-ems-observation-heatexposure.md) 
This profile constrains the Observation resource for representing the degree of burn through heat exposure. 

* [CH EMS Observation: Mission Time Status](StructureDefinition-ch-ems-observation-missiontimestatus.md) 
This profile constrains the Observation resource for representing the various mission times with their specific status, e.g. alarm, arrival at patient, handover patient. 

* [CH EMS Observation: NACA](StructureDefinition-ch-ems-observation-naca.md) 
This profile constrains the Observation resource for representing the injury severity using the NACA score. 

* [CH EMS Observation: Pupil Shape](StructureDefinition-ch-ems-observation-pupilshape.md) 
This profile constrains the Observation resource for representing the pupil shape. 

* [CH EMS Observation: Pupil Size](StructureDefinition-ch-ems-observation-pupilsize.md) 
This profile constrains the Observation resource for representing the size of the pupil. 

* [CH EMS Observation: Status Priority](StructureDefinition-ch-ems-observation-statuspriority.md) 
This profile constrains the Observation resource for representing the status of the priority (green, yellow, red). 

* [CH EMS Observation: Stroke/FAST](StructureDefinition-ch-ems-observation-stroke-fast.md) 
This profile constrains the Observation resource for representing the FAST (face, arm, speech, time) test in the context of a stroke examination. 

* [CH EMS Organization](StructureDefinition-ch-ems-organization.md) 
This profile constrains the Organization resource for representing organizations involved in the emergency chain, e.g. emergency services. 

* [CH EMS Patient](StructureDefinition-ch-ems-patient.md) 
This profile constrains the Patient resource for representing patient information and information about any participants involved. 

* [CH EMS Practitioner](StructureDefinition-ch-ems-practitioner.md) 
This profile constrains the Practitioner resource for representing practitioners involved in the emergency chain, e.g. paramedic (in training), transport paramedic, emergency doctor. 

* [CH EMS PractitionerRole](StructureDefinition-ch-ems-practitionerrole.md) 
This profile constrains the PractitionerRole resource for representing practitioners involved with the roles they perform, e.g. physician, caregiver. 

* [CH EMS Procedure (Base)](StructureDefinition-ch-ems-procedure.md) 
This profile constrains the Procedure resource to define the requirements for all specialized CH EMS Procedure profiles. 

* [CH EMS Procedure: Airways](StructureDefinition-ch-ems-procedure-airways.md) 
This profile constrains the Procedure resource for representing the airways procedures. 

* [CH EMS Procedure: Breathing](StructureDefinition-ch-ems-procedure-breathing.md) 
This profile constrains the Procedure resource for representing the breathing procedures. 

* [CH EMS Procedure: Precautions Infection](StructureDefinition-ch-ems-procedure-precautionsinfection.md) 
This profile constrains the Procedure resource for representing the precautions personnel when infectious mission/transport. 

* [CH EMS Procedure: Pretreatment](StructureDefinition-ch-ems-procedure-pretreatment.md) 
This profile constrains the Procedure resource for representing the pretreatment procedures. 

* [CH EMS Procedure: Transportation](StructureDefinition-ch-ems-procedure-transportation.md) 
This profile constrains the Procedure resource for representing the details of patient positioning and the used recovery aids. 

* [CH EMS Procedure: Wound Treatment](StructureDefinition-ch-ems-procedure-woundtreatment.md) 
This profile constrains the Procedure resource for representing the treatment of a wound. 

* [CH EMS ServiceRequest](StructureDefinition-ch-ems-servicerequest.md) 
This profile constrains the ServiceRequest resource for representing the requesting organization and further mission details. The requesting organization can either be contained in the ServiceRequest or be a separate entry in the document Bundle. 

### Data Type Profiles

*  [CH EMS CodeableConcept](StructureDefinition-ch-ems-codeableconcept.md) 

*  [CH EMS Coding](StructureDefinition-ch-ems-coding.md) 

*  [CH EMS Quantity](StructureDefinition-ch-ems-quantity.md) 

