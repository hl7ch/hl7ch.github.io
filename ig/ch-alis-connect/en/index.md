# Home - CH ALIS Connect (R4) v1.0.0

## Home

### Introduction

This Implementation Guide is provided to define a Mapping between the HL7 FHIR®© standard and the ALIS XML 5.1 standard provided by [ALIS Connect](https://www.alis-connect.ch/). For over 20 years, ALIS-Connect has represented for a reliable and standardized exchange of medical service data. The established interface standard ensures interoperability, security and efficiency in digital healthcare. Supported by a committed network of experts, ALIS-Connect stands for binding standardization and certified quality. The certification ensures that software solutions are correctly integrated and continuously developed further.

#### The ALIS Interface

[ALIS](https://www.alis-connect.ch/) is an XML-based standard interface for the electronic transmission of services between IT systems in the hospital and healthcare sector. It supports in particular the data exchange between service-recording, clinical, radiology and other specialist systems on one side and billing systems on the other. In addition, ALIS enables the structured transmission of coding data according to the differing requirements of service providers, insurers and public authorities. In a file-based exchange, one or more Visits are documented, each grouping the patient case together with its individual services.

[ALIS 5.1](https://www.alis-connect.ch/) supports TARDOC and outpatient flat rates (ambulante Pauschalen), the national outpatient tariffs managed by [OAAT-OTMA AG](https://www.oaat-otma.ch/) (Organisation ambulante Arzttarife / Organisation des tarifs médicaux ambulatoires), the organization responsible for maintaining and further developing these tariffs. The version enables the transmission of additional information required for the correct tariff representation and billing. This includes diagnosis information at the level of the individual service, session information according to Annex B of the tariff, and the assignment of laboratory, pathology or report services in line with the tariff agreement. ALIS 5.1 thereby establishes the basis for representing the extended requirements of TARDOC and outpatient flat rates in a standardized, traceable and interoperable way between the participating systems.

#### Mapping to FHIR financial and administrative resources

HL7 FHIR provides a dedicated set of [financial and administrative resources](https://www.hl7.org/fhir/financial-module.html) for representing billing and accounting information, such as `Account`, `Invoice`, `Claim` and `ChargeItem`. Among these, the `ChargeItem` resource fits closest to the information contained in a service within an ALIS Visit: it describes a single billable item — the service that was performed, the products and codes involved, the quantity and the context (patient, encounter and performer) — and is intended to be aggregated for subsequent billing. For this reason the mapping in this guide centers on `ChargeItem`, where each ALIS service of a Visit is represented as one `ChargeItem`, transmitted together within a single transaction Bundle (see [Mapping](mapping.md)).

[Changelog](changelog.md) with significant changes, open and closed issues.

**Download**: You can download this implementation guide in npm format from [here](../package.tgz).

### Scope

This document presents ALIS-connect use concepts defined via FHIR processable artefacts:

* [Logical Models](logicalmodels.md) - is the mapping of the ALIS-Connect XML specification
* [Maps](mapping.md) - are defined rules that describe how the ALIS-Connect XML structure relates to the FHIR structure
* [Profiles](profiles.md) - are useful constraints of FHIR resources for ALIS-connect use
* [Extensions](extensions.md) - are FHIR extensions that are added for local use, covering needed ALIS-connect concepts
* [Terminologies](terminology.md) - are defined or referenced code systems and value sets for ALIS-connect context

### Governance

This implementation guide is managed by [ALIS-Connect](https://www.alis-connect.ch/).

### Collaboration

This guide is the product of collaborative work undertaken with participants from:

* [ALIS-Connect technical committee](https://www.alis-connect.ch/)
* [HL7 Switzerland](https://www.hl7.ch/)

### IP Statements

This document is licensed under Creative Commons "No Rights Reserved" ([CC0](https://creativecommons.org/publicdomain/zero/1.0/)).

HL7®, HEALTH LEVEL SEVEN®, FHIR® and the FHIR ![](icon-fhir-16.png)® are trademarks owned by Health Level Seven International, registered with the United States Patent and Trademark Office.

This implementation guide contains and references intellectual property owned by third parties ("Third Party IP"). Acceptance of these License Terms does not grant any rights with respect to Third Party IP. The licensee alone is responsible for identifying and obtaining any necessary licenses or authorizations to utilize Third Party IP in connection with the specification or otherwise.

This publication includes IP covered under the following statements.

* CC0-1.0

* [CH ALIS ParamTyp](CodeSystem-ch-alis-connect-paramtyp.md): [ChAlisExtensionParameterV40](StructureDefinition-ch-alis-connect-ext-parameterv40.md) and [ChAlisParamTyp](ValueSet-ch-alis-connect-paramtyp.md)
* [CH ALIS PersonTyp](CodeSystem-ch-alis-connect-persontyp.md): [ChAlisChargeItem](StructureDefinition-ch-alis-connect-chargeitem.md), [ChAlisPersonTyp](ValueSet-ch-alis-connect-persontyp.md)... Show 7 more, [ChargeItem/ChargeItemLKAATIcd](ChargeItem-ChargeItemLKAATIcd.md), [ChargeItem/ChargeItemLKAATIcd-45679](ChargeItem-ChargeItemLKAATIcd-45679.md), [ChargeItem/ChargeItemLKAATIcd-45680](ChargeItem-ChargeItemLKAATIcd-45680.md), [ChargeItem/ChargeItemLKAATIcdSessionB](ChargeItem-ChargeItemLKAATIcdSessionB.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45679](ChargeItem-ChargeItemLKAATIcdSessionB-45679.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45680](ChargeItem-ChargeItemLKAATIcdSessionB-45680.md) and [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md)
* [Swiss Medical Specialties (Fachbereiche)](CodeSystem-swiss-medical-specialties.md): [ChAlisExtensionSectionCode](StructureDefinition-ch-alis-connect-ext-sectioncode.md), [ChAlisExtensionServiceAssignment](StructureDefinition-ch-alis-connect-ext-serviceassignment.md)... Show 6 more, [ChargeItem/ChargeItemLKAATIcd](ChargeItem-ChargeItemLKAATIcd.md), [ChargeItem/ChargeItemLKAATIcd-45679](ChargeItem-ChargeItemLKAATIcd-45679.md), [ChargeItem/ChargeItemLKAATIcd-45680](ChargeItem-ChargeItemLKAATIcd-45680.md), [ChargeItem/ChargeItemLabServiceAssignment](ChargeItem-ChargeItemLabServiceAssignment.md), [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md) and [SwissMedicalSpecialities](ValueSet-SwissMedicalSpecialities.md)
* [eCH-011 Types](http://fhir.ch/ig/ch-term/3.5.0/CodeSystem-ech-11.html): [ChAlisPatient](StructureDefinition-ch-alis-connect-patient.md)
* [Leistungskatalog ambulante Arzttarife (LKAAT)](CodeSystem-LKAAT.md): [ChargeItem/ChargeItemLKAATIcd](ChargeItem-ChargeItemLKAATIcd.md), [ChargeItem/ChargeItemLKAATIcd-45679](ChargeItem-ChargeItemLKAATIcd-45679.md)... Show 6 more, [ChargeItem/ChargeItemLKAATIcd-45680](ChargeItem-ChargeItemLKAATIcd-45680.md), [ChargeItem/ChargeItemLKAATIcdSessionB](ChargeItem-ChargeItemLKAATIcdSessionB.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45679](ChargeItem-ChargeItemLKAATIcdSessionB-45679.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45680](ChargeItem-ChargeItemLKAATIcdSessionB-45680.md), [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md) and [LKAAT](ValueSet-lkaat.md)


* This material contains content that is copyright of SNOMED International. Implementers of these specifications must have the appropriate SNOMED CT Affiliate license - for more information contact [https://www.snomed.org/get-snomed](https://www.snomed.org/get-snomed) or [info@snomed.org](mailto:info@snomed.org).

* [SNOMED Clinical Terms&reg; (SNOMED CT&reg;)](http://hl7.org/fhir/R4/codesystem-snomedct.html): [ChAlisCondition](StructureDefinition-ch-alis-connect-condition.md), [ChAlisLateralitySnomed](ValueSet-ch-alis-connect-laterality-snomed.md) and [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md)


* This material derives from the HL7 Terminology (THO). THO is copyright ©1989+ Health Level Seven International and is made available under the CC0 designation. For more licensing information see: [https://terminology.hl7.org/license.html](https://terminology.hl7.org/license.html)

* [re-admissionIndicator](http://terminology.hl7.org/7.5.0/CodeSystem-v2-0092.html): [ChAlisEncounter](StructureDefinition-ch-alis-connect-encounter.md)
* [identifierType](http://terminology.hl7.org/7.5.0/CodeSystem-v2-0203.html): [ChAlisEncounter](StructureDefinition-ch-alis-connect-encounter.md), [ChAlisPatient](StructureDefinition-ch-alis-connect-patient.md)... Show 8 more, [ChargeItem/ChargeItemLKAATIcd](ChargeItem-ChargeItemLKAATIcd.md), [ChargeItem/ChargeItemLKAATIcd-45679](ChargeItem-ChargeItemLKAATIcd-45679.md), [ChargeItem/ChargeItemLKAATIcd-45680](ChargeItem-ChargeItemLKAATIcd-45680.md), [ChargeItem/ChargeItemLKAATIcdSessionB](ChargeItem-ChargeItemLKAATIcdSessionB.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45679](ChargeItem-ChargeItemLKAATIcdSessionB-45679.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45680](ChargeItem-ChargeItemLKAATIcdSessionB-45680.md), [ChargeItem/ChargeItemLabServiceAssignment](ChargeItem-ChargeItemLabServiceAssignment.md) and [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md)
* [ActCode](http://terminology.hl7.org/7.5.0/CodeSystem-v3-ActCode.html): [ChargeItem/ChargeItemLKAATIcd](ChargeItem-ChargeItemLKAATIcd.md), [ChargeItem/ChargeItemLKAATIcd-45679](ChargeItem-ChargeItemLKAATIcd-45679.md)... Show 6 more, [ChargeItem/ChargeItemLKAATIcd-45680](ChargeItem-ChargeItemLKAATIcd-45680.md), [ChargeItem/ChargeItemLKAATIcdSessionB](ChargeItem-ChargeItemLKAATIcdSessionB.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45679](ChargeItem-ChargeItemLKAATIcdSessionB-45679.md), [ChargeItem/ChargeItemLKAATIcdSessionB-45680](ChargeItem-ChargeItemLKAATIcdSessionB-45680.md), [ChargeItem/ChargeItemLabServiceAssignment](ChargeItem-ChargeItemLabServiceAssignment.md) and [ChargeItem/ChargeItemPauschaleKomplett](ChargeItem-ChargeItemPauschaleKomplett.md)
* [RoleCode](http://terminology.hl7.org/7.5.0/CodeSystem-v3-RoleCode.html): [ChAlisPatient](StructureDefinition-ch-alis-connect-patient.md)


### Cross Version Analysis

This is an R4 IG. None of the features it uses are changed in R4B, so it can be used as is with R4B systems. Packages for both [R4 (ch.fhir.ig.ch-alis-connect.r4)](../package.r4.tgz) and [R4B (ch.fhir.ig.ch-alis-connect.r4b)](../package.r4b.tgz) are available.

### Dependency Table






