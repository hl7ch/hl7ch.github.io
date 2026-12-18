# Changelog - CH EMR (R4) v1.0.0

## Changelog

All significant changes to this FHIR implementation guide will be documented on this page.

### STU 1 (2026-12-18)

#### Open Issues

During the ballot, the following comment came in, which will be taken into account in the further development of CH EMR:

* [CH Emergency Record Advance Directive DocumentReference](https://github.com/hl7ch/ch-emr/issues/65)

See also open issues on [GitHub](https://github.com/hl7ch/ch-emr/issues).

#### Added

* [#60](https://github.com/hl7ch/ch-emr/issues/60): Home page explains Must Support and Obligations (approach, actors Creator and Consumer, obligation codes), which CH EMR takes over from the IPS IG

#### Changed

* Update dependencies hl7.terminology.r4 to 7.5.0 and hl7.fhir.uv.extensions.r4 to 5.4.1
* Alert Flags are distinguished by a fixed Flag.category (resuscitation decision: advance-directive, risk to healthcare personnel: safety), and the Alerts section has separate slices for both Flag types
* [#40](https://github.com/hl7ch/ch-emr/issues/40): Check dependencies – newer versions available for hl7.fhir.uv.extensions.r4 and hl7.fhir.uv.ips
* [#43](https://github.com/hl7ch/ch-emr/issues/43): Resuscitation status value set bound to the findings under 365870005 (Finding of resuscitation status)
* [#44](https://github.com/hl7ch/ch-emr/issues/44): Resuscitation status is recorded as a Flag in the IPS Alerts section; the separate resuscitation section is removed
* [#45](https://github.com/hl7ch/ch-emr/issues/45): SNOMED CT codes no longer carry the Swiss extension version; the International edition is used throughout
* [#46](https://github.com/hl7ch/ch-emr/issues/46): The Risk to Healthcare Personnel value set contains exactly the risk factors defined in the eNotfallpass concept
* [#47](https://github.com/hl7ch/ch-emr/issues/47): The cognitive and physical disability value sets are aligned with the eNotfallpass concept
* [#48](https://github.com/hl7ch/ch-emr/issues/48): The care team section slices target CH IPS Practitioner and CH IPS PractitionerRole
* [#49](https://github.com/hl7ch/ch-emr/issues/49): Document page explains the expectation on Patient.communication.language for implementers
* [#50](https://github.com/hl7ch/ch-emr/issues/50): Implant laterality is expressed by lateralised SNOMED CT body sites, and each implant should be documented with its own Device and DeviceUseStatement, also for implants on both sides; the BodyStructure profile and extension are removed
* [#51](https://github.com/hl7ch/ch-emr/issues/51): The UDI NamingSystems use identifiers in the CH EMR namespace instead of the HL7 International one
* [#52](https://github.com/hl7ch/ch-emr/issues/52): Disabilities are recorded only in the IPS Functional Status section; the two CH EMR disability sections and their Observation profiles are removed
*  

| | |
| :--- | :--- |
| [#54](https://github.com/hl7ch/ch-emr/issues/54): Removed the invalid system | version URI in the Medication examples |

 
* [#56](https://github.com/hl7ch/ch-emr/issues/56): The MRI safety status of a Device is restricted to the children of NCIt C106044 (MR Safe, MR Conditional, MR Unsafe and the newly added Safety in MRI Not Evaluated), enforced by the invariant ch-emr-dev-mri-safety-code
* [#56](https://github.com/hl7ch/ch-emr/issues/56): MRI safety status uses NCI Thesaurus codes instead of a CH EMR code system, and the Device binding is now preferred
* [#57](https://github.com/hl7ch/ch-emr/issues/57): The Security and Privacy page is removed (also #64); security and privacy requirements for CH EMR documents follow from the EPDG and its ordinances, the FADP and the eHealth Suisse documents, which the IG no longer restates
* [#59](https://github.com/hl7ch/ch-emr/issues/59): Risks to healthcare personnel are now carried in the IPS Alerts section (LOINC 104605-1) instead of a separate Risk factors section (46467-7); slice, examples, home page and value set description renamed accordingly
* [#61](https://github.com/hl7ch/ch-emr/issues/61): CH EMR depends on CH Core 7.0.0, CH IPS 2.0.1 and CH EMED 6.0.1, so it is based on a single CH Core version
* [#66](https://github.com/hl7ch/ch-emr/issues/66): The Advance Directives section and the document page state that the advance directive DocumentReference is based on CH Core DocumentReference
* [#66](https://github.com/hl7ch/ch-emr/issues/66): The advance directive DocumentReference describes how to record an ärztliche Notfallanordnung: type LOINC 93037-0 (Portable medical order form) and the accountable physician as author
* [#66](https://github.com/hl7ch/ch-emr/issues/66): The Observation profile for the resuscitation status (ch-emr-observation-resuscitation-status) and its example are removed; the resuscitation decision is carried only as a Flag (see #44)
*  

| | |
| :--- | :--- |
| [#66](https://github.com/hl7ch/ch-emr/issues/66): A Consent MAY be included in the Advance Directives section in addition to the resuscitation Flag (e.g. a nested provision with code 89666000 Cardiopulmonary resuscitation and type permit | deny); the Flag remains the at-a-glance alert that Creators and Consumers must support, and the advance directive reference extension may point to the Consent |

 
* [#66](https://github.com/hl7ch/ch-emr/issues/66): The resuscitation Flag is renamed from CH Emergency Record Flag Resuscitation Status (ch-emr-flag-resuscitation-status) to CH Emergency Record Flag Resuscitation Decision (ch-emr-flag-resuscitation-decision), and the Alerts section slice from resuscitationStatus to resuscitationDecision, in line with the SAMS term "Decisions on cardiopulmonary resuscitation" (Reanimationsentscheidungen)
* [#66](https://github.com/hl7ch/ch-emr/issues/66): CH Emergency Record Flag Resuscitation Decision: author is required (1..1) and restricted to Practitioner or PractitionerRole, the physician accountable for the decision; Organization and Patient are no longer allowed as author
* [#82](https://github.com/hl7ch/ch-emr/issues/82): Implant body site value set excludes the unlateralised parents of left/right concepts
* [#104](https://github.com/hl7ch/ch-emr/issues/104): Reduce the scope of the Cognitive Disability ValueSet to explicit codes for the categories named in the eNotfallpass concept

#### Fixed

* [#39](https://github.com/hl7ch/ch-emr/issues/39): Incorrect numbering of the titles
* [#41](https://github.com/hl7ch/ch-emr/issues/41): Corrected the grammar of "Der vollständige eNotfallpass" in the German use cases
* [#53](https://github.com/hl7ch/ch-emr/issues/53): Typo in the organ donation DocumentReference example, French use case translation, duplicated paragraph on the Document page, EX-Pregnancy uses valueCodeableConcept (must support in IPS), EX-MedicationStatement conforms to the CH EMR MedicationStatement profile and the EX-Composition title matches the example patient
* [#55](https://github.com/hl7ch/ch-emr/issues/55): Document - double title
* [#62](https://github.com/hl7ch/ch-emr/issues/62): Build QA, titles and typos duplicate MRI Safety Status title, package.tgz link, EDQM form code, expansion-params warning
* [#63](https://github.com/hl7ch/ch-emr/issues/63): Use case 3 states the haemoglobin value as 90 g/L instead of 9 g/L, and its example record contains the iron infusion and the haemoglobin value
* [#116](https://github.com/hl7ch/ch-emr/issues/116): Use case 2 lists a walking disability due to the hemisyndrome after the stroke as its physical disability, which is in the physical disability value set; the aphasia remains in the record but is no longer listed as a physical disability

