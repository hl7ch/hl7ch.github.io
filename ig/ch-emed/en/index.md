# Home - CH EMED (R4) v6.0.1

## Home

### Introduction

The CH EMED implementation guide describes the FHIR representation of the **documents for the exchange of medication information** in the context of the EPR (electronic patient record) in Switzerland. This implementation guide is dependent on [CH Core](http://fhir.ch/ig/ch-core/index.html) and [CH Term](http://fhir.ch/ig/ch-term/index.html), which describe the Swiss specific context, especially related to the Swiss EPR.

Initially this implementation guide was based on the CDA-CH-EMED eMedication ART-DECOR® specification which has been published by [eHealth Suisse](https://www.e-health-suisse.ch/en/home.html). CDA-CH-EMED defined the eMedication documents for the information exchange in the context of the EPR in Switzerland. The documents were based on the IHE Pharmacy Technical Framework modelled and specialized in the Building Block Repository CH-PHARM. Base for this modelling was the report from [IPAG eMedikation, 7.6.2017](https://www.e-health-suisse.ch/fileadmin/user_upload/Dokumente/2017/D/170607_Bericht_eMedikation_IPAG.pdf) and the work of IPAG/eHealth Suisse.

Due to difficulties in modeling and mapping, the further development of the specifications, especially in the area of dosage, has been difficult. This and the fact that the format CDA-CH-EMED was only little in use, led then to the fact that the CDA format was abandoned and the exchange format on the basis of FHIR was developed further.

#### Scope

The following documents have been defined (and described in more detail on the respective subsections):

* [Medication Treatment Plan document](medication-treatment-plan-document.md)
* [Medication Prescription document](medication-prescription-document.md)
* [Medication Dispense document](medication-dispense-document.md)
* [Pharmaceutical Advice document](pharmaceutical-advice-document.md)
* [Medication List document](medication-list-document.md)
* [Medication Card document](medication-card-document.md)

The use case ([de](usecase-german.md), [fr](usecase-french.md)) illustrates the processes related to medication. In successive steps, situations are depicted in which the various eMedication documents are used. For each step, the structured FHIR examples are provided.

To explain the different focus areas in more detail, there is a guidance section with the following topics:

* [Dosage](dosage.md)
* [Repeated Dispense (Prescription)](repeated-dispense.md)
* [Authorship (Author(s) & Timestamp)](authorship.md)
* [Relationship Between Documents](relationship-between-documents.md)

[Changelog](changelog.md) with significant changes, open and closed issues.

**Download**: You can download this implementation guide in [npm format](https://confluence.hl7.org/display/FHIR/NPM+Package+Specification) from [here](../package.tgz).

### Conformance Expectations

#### Key Words

The key words MUST, MUST NOT, REQUIRED, SHALL, SHALL NOT, SHOULD, SHOULD NOT, RECOMMENDED, MAY, and OPTIONAL in this implementation guide are to be interpreted as described in [RFC 2119](https://www.ietf.org/rfc/rfc2119.txt).

#### MustSupport

For all elements listed in the **minimum data set in the [IPAG report](https://www.e-health-suisse.ch/fileadmin/user_upload/Dokumente/2017/D/170607_Bericht_eMedikation_IPAG.pdf)** the corresponding FHIR elements 'mustSupport' flag have been set to `true`. 'MustSupport' flags are currently only defined for the [Medication Card document](medication-card-document.md#fhir-document-bundle).

##### Meaning of the Flag MustSupport for this Implementation Guide

The flag [mustSupport](https://www.hl7.org/fhir/profiling.html#mustsupport) follows the IHE use of **R2** as defined in [Appendix Z](https://profiles.ihe.net/ITI/TF/Volume2/ch-Z.html#z.10-profiling-conventions-for-constraints-on-fhir). It demands that the content creator **'must support' these elements if they are known**. If the sending application has data for the element, it is REQUIRED to populate the element with a non-empty value. If the value is not known, the element MAY be omitted. A receiving application MAY ignore the information conveyed by the element. A receiving application SHALL NOT raise an error solely due to the presence or absence of the element.

##### Implication of MustSupport to the Original Representation

The original representation of the [Medication Card document](medication-card-document.md#fhir-document-bundle) and the [Medication Prescription document](medication-prescription-document.md#fhir-document-bundle) MUST be embedded as a PDF in PDF/A-1 or PDF/A-2 format. If elements of the minimum data set in the IPAG report are provided in the bundle, they are also REQUIRED to be represented in the original representation (PDF). Guidance on the readable representation of EPR documents with an example of handling the referencing from narrative to data can be found [here](https://fhir.ch/ig/ch-core/guidance.html#readable-representation-of-epr-documents).

### Collaboration

This guide is the product of collaborative work undertaken with participants from:

* [Swiss FHIR Implementers Community](https://www.fhir.ch)
* [HL7 Switzerland](https://www.hl7.ch)
* [eHealth Suisse](https://www.e-health-suisse.ch/startseite.html)

### IP Statements

This document is licensed under Creative Commons "No Rights Reserved" ([CC0](https://creativecommons.org/publicdomain/zero/1.0/)).

HL7®, HEALTH LEVEL SEVEN®, FHIR® and the FHIR ![](icon-fhir-16.png)® are trademarks owned by Health Level Seven International, registered with the United States Patent and Trademark Office.

This implementation guide contains and references intellectual property owned by third parties ("Third Party IP"). Acceptance of these License Terms does not grant any rights with respect to Third Party IP. The licensee alone is responsible for identifying and obtaining any necessary licenses or authorizations to utilize Third Party IP in connection with the specification or otherwise.

This publication includes IP covered under the following statements.

* CC0-1.0

* [EDQM - Standard Terms](http://fhir.ch/ig/ch-term/3.5.0/CodeSystem-edqm-standardterms.html): [Bundle/1-1-MedicationTreatmentPlan](Bundle-1-1-MedicationTreatmentPlan.md), [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md)... Show 36 more, [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md), [Bundle/2-3-MedicationTreatmentPlan](Bundle-2-3-MedicationTreatmentPlan.md), [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-5-MedicationTreatmentPlan](Bundle-2-5-MedicationTreatmentPlan.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [Bundle/2-7-MedicationCard](Bundle-2-7-MedicationCard.md), [Bundle/2-7-MedicationCard-UUIDfullUrl](Bundle-2-7-MedicationCard-UUIDfullUrl.md), [Bundle/3-1-MedicationDispense](Bundle-3-1-MedicationDispense.md), [Bundle/3-2-MedicationDispense](Bundle-3-2-MedicationDispense.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md), [CHEMEDDosage](StructureDefinition-ch-emed-dosage.md), [CHEMEDMedication](StructureDefinition-ch-emed-medication.md), [CHEMEDMedicationAdministration](StructureDefinition-ch-emed-medicationadministration.md), [Medication/MedicationWithATC](Medication-MedicationWithATC.md), [Medication/MedicationWithTwoIngredients](Medication-MedicationWithTwoIngredients.md), [Medication/TriatecWithCodeNotFromVS](Medication-TriatecWithCodeNotFromVS.md), [Medication/TriatecWithLocalCodes](Medication-TriatecWithLocalCodes.md), [MedicationAdministration/3-1-MedAdminNacl](MedicationAdministration-3-1-MedAdminNacl.md), [MedicationAdministration/3-2-MedAdminFentanyl](MedicationAdministration-3-2-MedAdminFentanyl.md), [MedicationDispense/1-2-MedDispTriatec](MedicationDispense-1-2-MedDispTriatec.md), [MedicationDispense/2-1-MedDispTriatec](MedicationDispense-2-1-MedDispTriatec.md), [MedicationDispense/2-4-MedDispBeloczok](MedicationDispense-2-4-MedDispBeloczok.md), [MedicationDispense/MedDispTriatec-WasNotSubstituted](MedicationDispense-MedDispTriatec-WasNotSubstituted.md), [MedicationDispense/MedDispTriatec-WasSubstituted](MedicationDispense-MedDispTriatec-WasSubstituted.md), [MedicationRequest/2-6-MedReqNorvasc](MedicationRequest-2-6-MedReqNorvasc.md), [MedicationRequest/MedReq-ChangeMedication](MedicationRequest-MedReq-ChangeMedication.md), [MedicationRequest/MedReq-ComplexDosage](MedicationRequest-MedReq-ComplexDosage.md), [MedicationStatement/1-1-MedStatTriatec](MedicationStatement-1-1-MedStatTriatec.md), [MedicationStatement/2-1-MedStatTriatec](MedicationStatement-2-1-MedStatTriatec.md), [MedicationStatement/2-3-MedStatBeloczok](MedicationStatement-2-3-MedStatBeloczok.md), [MedicationStatement/2-5-MedStatNorvasc](MedicationStatement-2-5-MedStatNorvasc.md), [MedicationStatement/2-7-MedStatBeloczok](MedicationStatement-2-7-MedStatBeloczok.md), [MedicationStatement/2-7-MedStatNorvasc](MedicationStatement-2-7-MedStatNorvasc.md), [MedicationStatement/AsNeededWithMaxDose](MedicationStatement-AsNeededWithMaxDose.md), [MedicationStatement/MedStatTriatec-ChangeDosage](MedicationStatement-MedStatTriatec-ChangeDosage.md) and [MedicationStatement/NotRecommendedTimingCodes](MedicationStatement-NotRecommendedTimingCodes.md)
* [IHE Pharmaceutical Advice Status List CS](http://fhir.ch/ig/ch-term/3.5.0/CodeSystem-ihe-pharmaceuticaladvicestatuslist.html): [Bundle/2-2-PharmaceuticalAdvice](Bundle-2-2-PharmaceuticalAdvice.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md)... Show 4 more, [CHEMEDObservation](StructureDefinition-ch-emed-observation.md), [Observation/2-2-ObsPharmaceuticalAdvice](Observation-2-2-ObsPharmaceuticalAdvice.md), [Observation/Obs-ChangeDosage](Observation-Obs-ChangeDosage.md) and [Observation/PharmaceuticalAdvice-ChangeMedicament](Observation-PharmaceuticalAdvice-ChangeMedicament.md)


* The UCUM codes, UCUM table (regardless of format), and UCUM Specification are copyright 1999-2009, Regenstrief Institute, Inc. and the Unified Codes for Units of Measures (UCUM) Organization. All rights reserved. [https://ucum.org/trac/wiki/TermsOfUse](https://ucum.org/trac/wiki/TermsOfUse)

* [Unified Code for Units of Measure (UCUM)](http://hl7.org/fhir/uv/xver-r5.r4/0.1.0/CodeSystem-v3-ucum.html): [Bundle/1-1-MedicationTreatmentPlan](Bundle-1-1-MedicationTreatmentPlan.md), [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md)... Show 33 more, [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md), [Bundle/2-3-MedicationTreatmentPlan](Bundle-2-3-MedicationTreatmentPlan.md), [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-5-MedicationTreatmentPlan](Bundle-2-5-MedicationTreatmentPlan.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [Bundle/2-7-MedicationCard](Bundle-2-7-MedicationCard.md), [Bundle/2-7-MedicationCard-UUIDfullUrl](Bundle-2-7-MedicationCard-UUIDfullUrl.md), [Bundle/3-1-MedicationDispense](Bundle-3-1-MedicationDispense.md), [Bundle/3-2-MedicationDispense](Bundle-3-2-MedicationDispense.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md), [Medication/MedicationWithATC](Medication-MedicationWithATC.md), [Medication/MedicationWithTwoIngredients](Medication-MedicationWithTwoIngredients.md), [Medication/TriatecWithCodeNotFromVS](Medication-TriatecWithCodeNotFromVS.md), [Medication/TriatecWithLocalCodes](Medication-TriatecWithLocalCodes.md), [MedicationAdministration/3-1-MedAdminNacl](MedicationAdministration-3-1-MedAdminNacl.md), [MedicationAdministration/3-2-MedAdminFentanyl](MedicationAdministration-3-2-MedAdminFentanyl.md), [MedicationDispense/1-2-MedDispTriatec](MedicationDispense-1-2-MedDispTriatec.md), [MedicationDispense/2-1-MedDispTriatec](MedicationDispense-2-1-MedDispTriatec.md), [MedicationDispense/2-4-MedDispBeloczok](MedicationDispense-2-4-MedDispBeloczok.md), [MedicationDispense/MedDispTriatec-WasNotSubstituted](MedicationDispense-MedDispTriatec-WasNotSubstituted.md), [MedicationDispense/MedDispTriatec-WasSubstituted](MedicationDispense-MedDispTriatec-WasSubstituted.md), [MedicationRequest/2-6-MedReqNorvasc](MedicationRequest-2-6-MedReqNorvasc.md), [MedicationRequest/MedReq-ChangeMedication](MedicationRequest-MedReq-ChangeMedication.md), [MedicationRequest/MedReq-ComplexDosage](MedicationRequest-MedReq-ComplexDosage.md), [MedicationStatement/1-1-MedStatTriatec](MedicationStatement-1-1-MedStatTriatec.md), [MedicationStatement/2-1-MedStatTriatec](MedicationStatement-2-1-MedStatTriatec.md), [MedicationStatement/2-3-MedStatBeloczok](MedicationStatement-2-3-MedStatBeloczok.md), [MedicationStatement/2-5-MedStatNorvasc](MedicationStatement-2-5-MedStatNorvasc.md), [MedicationStatement/2-7-MedStatBeloczok](MedicationStatement-2-7-MedStatBeloczok.md), [MedicationStatement/2-7-MedStatNorvasc](MedicationStatement-2-7-MedStatNorvasc.md), [MedicationStatement/AsNeededWithMaxDose](MedicationStatement-AsNeededWithMaxDose.md), [MedicationStatement/MedStatTriatec-ChangeDosage](MedicationStatement-MedStatTriatec-ChangeDosage.md) and [MedicationStatement/NotRecommendedTimingCodes](MedicationStatement-NotRecommendedTimingCodes.md)


* This artifact includes content from Anatomical Therapeutic Chemical (ATC) classification system. ATC codes are copyright World Health Organization (WHO) Collaborating Centre for Drug Statistics Methodology. Terms & Conditions in https://www.whocc.no/use_of_atc_ddd/

* : [Medication/MedicationWithATC](Medication-MedicationWithATC.md)


* This material contains content from [LOINC](http://loinc.org). LOINC is copyright © 1995-2020, Regenstrief Institute, Inc. and the Logical Observation Identifiers Names and Codes (LOINC) Committee and is available at no cost under the [license](http://loinc.org/license). LOINC® is a registered United States trademark of Regenstrief Institute, Inc.

* LOINC: [Bundle/1-1-MedicationTreatmentPlan](Bundle-1-1-MedicationTreatmentPlan.md), [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md)... Show 27 more, [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md), [Bundle/2-2-PharmaceuticalAdvice](Bundle-2-2-PharmaceuticalAdvice.md), [Bundle/2-3-MedicationTreatmentPlan](Bundle-2-3-MedicationTreatmentPlan.md), [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-5-MedicationTreatmentPlan](Bundle-2-5-MedicationTreatmentPlan.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [Bundle/2-7-MedicationCard](Bundle-2-7-MedicationCard.md), [Bundle/2-7-MedicationCard-UUIDfullUrl](Bundle-2-7-MedicationCard-UUIDfullUrl.md), [Bundle/3-1-MedicationDispense](Bundle-3-1-MedicationDispense.md), [Bundle/3-2-MedicationDispense](Bundle-3-2-MedicationDispense.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md), [CHEMEDCompositionMedicationCard](StructureDefinition-ch-emed-composition-medicationcard.md), [CHEMEDCompositionMedicationDispense](StructureDefinition-ch-emed-composition-medicationdispense.md), [CHEMEDCompositionMedicationList](StructureDefinition-ch-emed-composition-medicationlist.md), [CHEMEDCompositionMedicationPrescription](StructureDefinition-ch-emed-composition-medicationprescription.md), [CHEMEDCompositionMedicationTreatmentPlan](StructureDefinition-ch-emed-composition-medicationtreatmentplan.md), [CHEMEDCompositionPharmaceuticalAdvice](StructureDefinition-ch-emed-composition-pharmaceuticaladvice.md), [Composition/1-1-Composition](Composition-1-1-Composition.md), [Composition/1-2-Composition](Composition-1-2-Composition.md), [Composition/2-1-Composition](Composition-2-1-Composition.md), [Composition/2-2-Composition](Composition-2-2-Composition.md), [Composition/2-3-Composition](Composition-2-3-Composition.md), [Composition/2-4-Composition](Composition-2-4-Composition.md), [Composition/2-5-Composition](Composition-2-5-Composition.md), [Composition/3-1-Composition](Composition-3-1-Composition.md), [Composition/3-2-Composition](Composition-3-2-Composition.md) and [Composition/Comp-ChangeDosage](Composition-Comp-ChangeDosage.md)


* This material contains content that is copyright of SNOMED International. Implementers of these specifications must have the appropriate SNOMED CT Affiliate license - for more information contact [https://www.snomed.org/get-snomed](https://www.snomed.org/get-snomed) or [info@snomed.org](mailto:info@snomed.org).

* [SNOMED Clinical Terms&reg; (SNOMED CT&reg;)](http://hl7.org/fhir/R4/codesystem-snomedct.html): [Bundle/1-1-MedicationTreatmentPlan](Bundle-1-1-MedicationTreatmentPlan.md), [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md)... Show 51 more, [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md), [Bundle/2-2-PharmaceuticalAdvice](Bundle-2-2-PharmaceuticalAdvice.md), [Bundle/2-3-MedicationTreatmentPlan](Bundle-2-3-MedicationTreatmentPlan.md), [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-5-MedicationTreatmentPlan](Bundle-2-5-MedicationTreatmentPlan.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [Bundle/2-7-MedicationCard](Bundle-2-7-MedicationCard.md), [Bundle/2-7-MedicationCard-UUIDfullUrl](Bundle-2-7-MedicationCard-UUIDfullUrl.md), [Bundle/3-1-MedicationDispense](Bundle-3-1-MedicationDispense.md), [Bundle/3-2-MedicationDispense](Bundle-3-2-MedicationDispense.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md), [CHEMEDCompositionMedicationCard](StructureDefinition-ch-emed-composition-medicationcard.md), [CHEMEDCompositionMedicationDispense](StructureDefinition-ch-emed-composition-medicationdispense.md), [CHEMEDCompositionMedicationList](StructureDefinition-ch-emed-composition-medicationlist.md), [CHEMEDCompositionMedicationPrescription](StructureDefinition-ch-emed-composition-medicationprescription.md), [CHEMEDCompositionMedicationTreatmentPlan](StructureDefinition-ch-emed-composition-medicationtreatmentplan.md), [CHEMEDCompositionPharmaceuticalAdvice](StructureDefinition-ch-emed-composition-pharmaceuticaladvice.md), [CHEMEDMedication](StructureDefinition-ch-emed-medication.md), [Composition/1-1-Composition](Composition-1-1-Composition.md), [Composition/1-2-Composition](Composition-1-2-Composition.md), [Composition/2-1-Composition](Composition-2-1-Composition.md), [Composition/2-2-Composition](Composition-2-2-Composition.md), [Composition/2-3-Composition](Composition-2-3-Composition.md), [Composition/2-4-Composition](Composition-2-4-Composition.md), [Composition/2-5-Composition](Composition-2-5-Composition.md), [Composition/3-1-Composition](Composition-3-1-Composition.md), [Composition/3-2-Composition](Composition-3-2-Composition.md), [Composition/Comp-ChangeDosage](Composition-Comp-ChangeDosage.md), [Medication/MedicationWithATC](Medication-MedicationWithATC.md), [Medication/MedicationWithTwoIngredients](Medication-MedicationWithTwoIngredients.md), [Medication/TriatecWithCodeNotFromVS](Medication-TriatecWithCodeNotFromVS.md), [Medication/TriatecWithLocalCodes](Medication-TriatecWithLocalCodes.md), [MedicationAdministration/3-1-MedAdminNacl](MedicationAdministration-3-1-MedAdminNacl.md), [MedicationAdministration/3-2-MedAdminFentanyl](MedicationAdministration-3-2-MedAdminFentanyl.md), [MedicationDispense/1-2-MedDispTriatec](MedicationDispense-1-2-MedDispTriatec.md), [MedicationDispense/2-1-MedDispTriatec](MedicationDispense-2-1-MedDispTriatec.md), [MedicationDispense/2-4-MedDispBeloczok](MedicationDispense-2-4-MedDispBeloczok.md), [MedicationDispense/MedDispTriatec-WasNotSubstituted](MedicationDispense-MedDispTriatec-WasNotSubstituted.md), [MedicationDispense/MedDispTriatec-WasSubstituted](MedicationDispense-MedDispTriatec-WasSubstituted.md), [MedicationRequest/2-6-MedReqNorvasc](MedicationRequest-2-6-MedReqNorvasc.md), [MedicationRequest/MedReq-ChangeMedication](MedicationRequest-MedReq-ChangeMedication.md), [MedicationRequest/MedReq-ComplexDosage](MedicationRequest-MedReq-ComplexDosage.md), [MedicationStatement/1-1-MedStatTriatec](MedicationStatement-1-1-MedStatTriatec.md), [MedicationStatement/2-1-MedStatTriatec](MedicationStatement-2-1-MedStatTriatec.md), [MedicationStatement/2-3-MedStatBeloczok](MedicationStatement-2-3-MedStatBeloczok.md), [MedicationStatement/2-5-MedStatNorvasc](MedicationStatement-2-5-MedStatNorvasc.md), [MedicationStatement/2-7-MedStatBeloczok](MedicationStatement-2-7-MedStatBeloczok.md), [MedicationStatement/2-7-MedStatNorvasc](MedicationStatement-2-7-MedStatNorvasc.md), [MedicationStatement/AsNeededWithMaxDose](MedicationStatement-AsNeededWithMaxDose.md), [MedicationStatement/MedStatTriatec-ChangeDosage](MedicationStatement-MedStatTriatec-ChangeDosage.md) and [MedicationStatement/NotRecommendedTimingCodes](MedicationStatement-NotRecommendedTimingCodes.md)


* This material derives from the HL7 Terminology (THO). THO is copyright ©1989+ Health Level Seven International and is made available under the CC0 designation. For more licensing information see: [https://terminology.hl7.org/license.html](https://terminology.hl7.org/license.html)

* [identifierType](http://terminology.hl7.org/7.5.0/CodeSystem-v2-0203.html): [Bundle/1-1-MedicationTreatmentPlan](Bundle-1-1-MedicationTreatmentPlan.md), [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md)... Show 13 more, [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md), [Bundle/2-2-PharmaceuticalAdvice](Bundle-2-2-PharmaceuticalAdvice.md), [Bundle/2-3-MedicationTreatmentPlan](Bundle-2-3-MedicationTreatmentPlan.md), [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-5-MedicationTreatmentPlan](Bundle-2-5-MedicationTreatmentPlan.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [Bundle/2-7-MedicationCard](Bundle-2-7-MedicationCard.md), [Bundle/2-7-MedicationCard-UUIDfullUrl](Bundle-2-7-MedicationCard-UUIDfullUrl.md), [Bundle/3-1-MedicationDispense](Bundle-3-1-MedicationDispense.md), [Bundle/3-2-MedicationDispense](Bundle-3-2-MedicationDispense.md), [Bundle/PharmaceuticalAdvice-ChangeDosage](Bundle-PharmaceuticalAdvice-ChangeDosage.md), [Patient/MaxMoser](Patient-MaxMoser.md) and [Patient/MonikaWegmueller](Patient-MonikaWegmueller.md)
* [Substance Admin Substitution](http://terminology.hl7.org/7.5.0/CodeSystem-v3-substanceAdminSubstitution.html): [Bundle/1-2-MedicationDispense](Bundle-1-2-MedicationDispense.md), [Bundle/2-1-MedicationList](Bundle-2-1-MedicationList.md)... Show 10 more, [Bundle/2-4-MedicationDispense](Bundle-2-4-MedicationDispense.md), [Bundle/2-6-MedicationPrescription](Bundle-2-6-MedicationPrescription.md), [CHEMEDMedicationDispense](StructureDefinition-ch-emed-medicationdispense.md), [CHEMEDMedicationRequest](StructureDefinition-ch-emed-medicationrequest.md), [MedicationDispense/1-2-MedDispTriatec](MedicationDispense-1-2-MedDispTriatec.md), [MedicationDispense/2-1-MedDispTriatec](MedicationDispense-2-1-MedDispTriatec.md), [MedicationDispense/2-4-MedDispBeloczok](MedicationDispense-2-4-MedDispBeloczok.md), [MedicationDispense/MedDispTriatec-WasSubstituted](MedicationDispense-MedDispTriatec-WasSubstituted.md), [MedicationRequest/2-6-MedReqNorvasc](MedicationRequest-2-6-MedReqNorvasc.md) and [MedicationRequest/MedReq-ChangeMedication](MedicationRequest-MedReq-ChangeMedication.md)


### Cross Version Analysis

This is an R4 IG. None of the features it uses are changed in R4B, so it can be used as is with R4B systems. Packages for both [R4 (ch.fhir.ig.ch-emed.r4)](../package.r4.tgz) and [R4B (ch.fhir.ig.ch-emed.r4b)](../package.r4b.tgz) are available.

### Dependency Table









### Globals Table

*There are no Global profiles defined*

