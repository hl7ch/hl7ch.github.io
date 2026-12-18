# TC B 01 - CH VACD (R4) v7.0.0

## TC B 01

**Test Case B 01: Allergy to typhoid vaccine**

### Precondition

There is a ImmunizationAdministration document for the patient in the ehealth ecosystem the patient is connceted to.

### Sequence

The practitioner HCP1, creates an ImmunizationAdministration document with the earlier detected allergy to a vaccination and stores it in the eHealth ecosystem he is connected to.

### Result

The AllergyIntolerance entry can be found in the vaccination status of the patient in the ehealth ecosystem by aggregation of all Immunization Administration documents available in the ehealth ecosystem.

### Documents

* [B_D1_HCP1_C1](Bundle-B-D1-HCP1-C1.md)
* [B_D2_HCP1_C1](Bundle-B-D2-HCP1-C1.md)
* [Result. Dokument B 01](Bundle-RDB01.md)
* [Result. Dokument B 01b](Bundle-RDB01b.md)

### Entries

* [AllergyIntolerance TCB01_ALLINTO1](AllergyIntolerance-TCB01-ALLINTO1.md)
* [Immunization TCB01_IMMUN1](Immunization-TCB01-IMMUN1.md)
* [Immunization TCB01_IMMUN2](Immunization-TCB01-IMMUN2.md)

