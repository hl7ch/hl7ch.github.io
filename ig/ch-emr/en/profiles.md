# Profiles - CH EMR (R4) v1.0.0

## Profiles

### Resource Profiles

* [CH Emergency Record Advance Directive DocumentReference](StructureDefinition-ch-emr-documentreference-advance-directive.md) 
Reference to advance directives and emergency medical orders. A Patientenverfügung records the patient's will (type e.g. LOINC 75320-2 Advance directive). An ärztliche Notfallanordnung (ÄNO, emergency medical order) records the decisions for an emergency, such as the resuscitation decision, that the accountable physician has taken together with the patient or their representative; it is recorded with type LOINC 93037-0 (Portable medical order form) and with the accountable physician (Practitioner or PractitionerRole) as author. 

* [CH Emergency Record Bundle](StructureDefinition-ch-emr-bundle.md) 
Bundle profile for Emergency Record. 

* [CH Emergency Record Composition](StructureDefinition-ch-emr-composition.md) 
Swiss Emergency Record based on International Patient Summary 

* [CH Emergency Record Device](StructureDefinition-ch-emr-device.md) 
Device profile for implants in the Emergency Record. 
Each implanted device should be represented by its own Device with its own Unique Device Identifier (UDI) in `udiCarrier`, and referenced by its own [DeviceUseStatement](StructureDefinition-ch-emr-deviceusestatement.md). This also applies to implants of the same type on both sides of the body: bilateral knee prostheses, for example, are documented as two Devices, each with its own UDI, and two DeviceUseStatements with the left and the right body site, even where SNOMED CT has a "both" concept such as `36701003 |Both knees|`. 

* [CH Emergency Record Device Use Statement](StructureDefinition-ch-emr-deviceusestatement.md) 
Use of an implanted device in the Emergency Record. The `bodySite` is a SNOMED CT body structure code. Laterality is conveyed with the lateralised SNOMED CT concept (e.g. `287679003 |Left hip region structure|`). The unlateralised parent concept (e.g. `29836001 |Hip region structure|`) should not be used where lateralised sub-concepts exist, unless the side of the implant is not known. 
Each implanted device should be documented as its own [Device](StructureDefinition-ch-emr-device.md) with its own DeviceUseStatement, so that the Unique Device Identifier (UDI) of every implant is recorded. This also applies to implants on both sides of the body: bilateral knee prostheses, for example, are documented as two Devices and two DeviceUseStatements, one with `82169009 |Structure of left knee region|` and one with `6757004 |Structure of right knee region|`, and not as a single DeviceUseStatement with a "both" concept such as `36701003 |Both knees|`. 

* [CH Emergency Record DocumentReference](StructureDefinition-ch-emr-documentreference.md) 
DocumentReference profile for information on documents in the Emergency Record. 

* [CH Emergency Record Flag Resuscitation Decision](StructureDefinition-ch-emr-flag-resuscitation-decision.md) 
Flag profile for the patient's resuscitation decision (Reanimationsentscheid, REA-Status), e.g. for or not for attempted cardiopulmonary resuscitation. The resuscitation decision is a medical decision that the accountable physician takes, taking into account the patient's will and the medical assessment; it is typically documented in an ärztliche Notfallanordnung. The author of the Flag is therefore the accountable physician (Practitioner or PractitionerRole). The Flag references the advance directive(s) the decision is based on: the DocumentReference(s) (the ärztliche Notfallanordnung, if one exists, and e.g. the Patientenverfügung) and, if present, the corresponding Consent(s). The Flag is the at-a-glance alert that Creators and Consumers must support, also when the decision is additionally carried as a Consent. 

* [CH Emergency Record Medication Statement](StructureDefinition-ch-emr-medicationstatement.md) 
Medication Statement for the Swiss Emergency Record. Captures a medication the patient is taking with a treatment reason, a dose quantity, and a dosing schedule expressed using the CH EMED dosage pattern. 

* [CH Emergency Record RelatedPerson](StructureDefinition-ch-emr-relatedperson.md) 
RelatedPerson profile for emergency contacts and family members in the Emergency Record. 

* [CH Emergency Record Risk to Healthcare Personnel](StructureDefinition-ch-emr-flag-risk-to-healthcare-personnel.md) 
Risk to healthcare personnel emanating from the patient — typically a communicable / infectious-disease condition or another patient-side circumstance that healthcare personnel need to be aware of for their own safety when treating the patient in an emergency context. 

