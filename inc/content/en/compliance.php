<?php
// Quality Reporting Hub 360 product page text (English translation of the Italian text from the IBS Lab "Testi completi" document)
return [
    'title' => 'Quality Reporting Hub 360 for regulatory reporting',
    'subtitle' => 'Do you know the health of your regulatory reports?',
    'intro' => [
        'Quality Reporting Hub 360 (QRH360) is IBS Lab’s financial compliance platform for banks and financial intermediaries handling EMIR, SFTR and MiFIR reporting. It gives Compliance and Operations teams a single environment in which to check data before submission, monitor flows, analyse rejections and consult the history of checks.',
        'When data comes from several systems, tracing the source of an error can mean checking a number of different sources. Quality Reporting Hub 360 links checks, reports and their outcomes, so the team can see which flows need attention and where to step in.',
    ],
    'cta' => 'Request a demo',

    'doubt_title' => 'The cost of doubt in regulatory reporting',
    'doubt_intro' => 'With requirements such as those of EMIR Refit, even a working submission process can leave blind spots. Four questions help Compliance and Operations understand where to take action.',
    'doubts' => [
        ['title' => 'Late or partial checks', 'text' => 'Are checks limited to samples of reports already submitted, or do they only start after a challenge? When checks come late, recurring errors may surface during requests for clarification or supervisory inspections.'],
        ['title' => 'Data quality at source', 'text' => 'Can you identify inconsistent data and missing mandatory fields before submission? Errors can lead to rejections by Trade Repositories, as well as corrections and resubmissions.'],
        ['title' => 'Legacy systems and regulatory updates', 'text' => 'How long does it take from a new technical specification or ESMA Q&A to the update of your checks? Dependence on software releases can delay alignment and increase the risk of non-compliant submissions or disruptions.'],
        ['title' => 'Fragmented systems and information', 'text' => 'Do you have a single view of reports, rejections and open exceptions? When information is spread across several applications, building the full picture takes longer and makes it harder to coordinate remediation.'],
    ],

    'benefits_eyebrow' => 'Compliance exception management',
    'benefits_title' => 'What changes in day-to-day work',
    'benefits' => [
        ['title' => 'A single view of flows', 'text' => 'At the start of the day, the team reviews report outcomes and identifies open exceptions from the same dashboard. In the demo you can measure how long it takes to get an overview of the flows to be checked.'],
        ['title' => 'Pre-submission checks', 'text' => 'If a mandatory field is missing, the check highlights the data to be corrected before transmission. You can count the exceptions caught at this stage and monitor rejections caused by the same error.'],
        ['title' => 'Rejection management', 'text' => 'When a Trade Repository rejects a report, the team reviews the reason for the rejection together with the data concerned. You can measure the time needed to trace the root cause.'],
        ['title' => 'Evidence for reviews', 'text' => 'During an internal audit, the team retrieves the report, the checks performed and the feedback received. You can verify which evidence is available and how long it takes to reconstruct the case.'],
        ['title' => 'Automated reconciliation', 'text' => 'The platform compares transaction and collateral data with the available feedback, according to the configured rules. The team can focus on the remaining breaks. In the demo you can see how many positions are matched and how many require manual analysis.'],
        ['title' => 'Updates to checks', 'text' => 'When a rule changes, IBS Lab works alongside the team to analyse the specifications and update the applicable checks. A useful indicator is the time between identifying the change and the updated check becoming available.'],
        ['title' => 'Traceability and export for audits', 'text' => 'The history of reports sent and received helps reconstruct the path of a report and prepare the required evidence. In the demo you can see which data can be exported and how long it takes to retrieve it.'],
    ],

    'health_title' => 'A view of the health of your reporting',
    'health_text' => 'Which flows have been processed? Which exceptions are still open? Which reports need action? Quality Reporting Hub 360 makes this information available in the same environment. IBS Lab supports the bank in interpreting the results to distinguish one-off incidents from recurring issues and decide where to take action.',
    'steps_title' => 'The control flow in four stages',
    'steps' => [
        ['title' => 'Pre-matching and validation', 'text' => 'Identification of incomplete or inconsistent data before submission.'],
        ['title' => 'Continuous monitoring', 'text' => 'Monitoring of positions, flows, outcomes and quality indicators from the dashboard.'],
        ['title' => 'Automated reconciliation', 'text' => 'Matching of data against feedback from Trade Repositories and counterparties, where applicable.'],
        ['title' => 'Traceability and reporting', 'text' => 'Access to the history and preparation of evidence for audits and reviews.'],
    ],
    // Images go in assets/img/compliance-hub/ with these names: the section only appears when they are present
    'screens' => [
        ['file' => 'schermata-1-dashboard', 'title' => 'Dashboard', 'text' => 'The summary view shows the status of flows and open exceptions. From here the team identifies the report to be checked.'],
        ['file' => 'schermata-2-dettaglio', 'title' => 'Check detail', 'text' => 'The check highlights the missing mandatory field and shows the rule that generated the exception.'],
        ['file' => 'schermata-3-esito', 'title' => 'Outcome and history', 'text' => 'After correction and submission, the team reviews the outcome received and finds in the history the check that had flagged the issue.'],
    ],
    'screen_label' => 'Screen',
    'screen_note' => 'Quality Reporting Hub 360 screen with sample data',

    'offer_title' => 'Platform, operational support and quality control',
    'offer' => [
        ['title' => 'Quality Reporting Hub 360', 'text' => 'The platform brings together reporting flows and outcomes, applies the configured validation rules and makes the history of checks available for consultation.'],
        ['title' => 'Operational support', 'text' => 'We work alongside Compliance and Operations to analyse flows, manage exceptions and translate regulatory updates into operational checks.'],
        ['title' => 'Data quality control', 'text' => 'We analyse submitted reports and the outcomes received to identify recurring errors, assess the effectiveness of checks and set remediation priorities.'],
    ],
    'regimes_title' => 'Features by regulatory regime',
    'regimes' => [
        ['title' => 'EMIR', 'text' => 'Management of ETD and OTC derivatives reporting under EMIR Refit, UTI pairing, monitoring of lifecycle events, analysis of outcomes and automated reconciliation with Trade Repositories.'],
        ['title' => 'SFTR', 'text' => 'Data validation and checks for repurchase agreements (repos), securities lending and collateral swaps. Analysis of rejections and checks on collateral data.'],
        ['title' => 'MiFID II / MiFIR', 'text' => 'Accuracy and completeness checks and monitoring of transaction reporting outcomes to the national competent authority (NCA), either directly or via an ARM depending on the flow. Checks on post-trade transparency via APA, where included in the scope of the service.'],
    ],
    'features_title' => 'Integration, analysis and updates',
    'features' => [
        ['title' => 'Integration with banking systems', 'text' => 'The platform integrates via API with front- and back-office systems and supports the normalisation of file formats, including ISO 20022, depending on the scope of the integration.'],
        ['title' => 'AI-assisted exception analysis', 'text' => 'Artificial intelligence algorithms support exception analysis as well as control and monitoring activities.'],
        ['title' => 'End-to-end Quality Check', 'text' => 'Quality control covers the completeness, consistency and traceability of data before, during and after transmission. Analysis of rejections and recurring exceptions helps prepare evidence and respond to requests for clarification.'],
        ['title' => 'Regulatory updates', 'text' => 'IBS Lab follows developments in the technical specifications and ESMA Q&As and assesses how to implement the changes in the checks and flows concerned.'],
    ],

    'faq_title' => 'Frequently asked questions',
    'faq' => [
        ['q' => 'How does Quality Reporting Hub 360 work?', 'a' => 'It brings together checks, exceptions and outcomes, allowing you to follow the path of a report.'],
        ['q' => 'How does it integrate with our systems?', 'a' => 'We start from your source systems and existing flows to define interfaces, the data to be captured and the checks to be configured.'],
        ['q' => 'Can we start with a single flow?', 'a' => 'During the analysis phase we agree the initial scope together, starting from the priority flow.'],
        ['q' => 'What support does IBS Lab provide after go-live?', 'a' => 'Support may include exception analysis, periodic reviews and updates to checks, according to the agreed service.'],
        ['q' => 'What will we see in the demo?', 'a' => 'We will follow a report from data validation through to its outcome, showing where to find exceptions and the history of checks.'],
    ],

    'closing' => 'Request a personalised 30-minute demo with IBS Lab specialists. We will follow a flow of your choice, from data validation to the submission outcome.',
    'closing_info' => 'For information, write to',
];
