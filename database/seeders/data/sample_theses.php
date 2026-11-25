<?php

/*
|--------------------------------------------------------------------------
| Sample Theses
|--------------------------------------------------------------------------
|
| Curated, fictional CCSS theses used by SampleThesisSeeder for local
| testing. Programs refer to codes created by ProgramSeeder. All figures,
| respondents and results are invented.
|
*/

return [
    [
        'title' => 'Development of a Web-Based Inventory Management System with QR Code Tracking for Small Retail Businesses',
        'program' => 'BSIT',
        'year' => 2018,
        'status' => 'approved',
        'keywords' => ['inventory management', 'QR code', 'web application', 'small retail business', 'Laravel'],
        'abstract' => <<<'TEXT'
Small retail businesses in Metro Manila commonly record stock movements in notebooks or spreadsheets, which leads to inaccurate counts, delayed reordering and losses from unrecorded items. This study aimed to develop a web-based inventory management system that uses QR codes to track products from delivery to sale. Specifically, it sought to automate stock-in and stock-out recording, generate low-stock alerts, and produce daily and monthly sales and inventory reports.

The researchers adopted the Agile Scrum methodology, delivering the system in four two-week sprints with feedback from three partner sari-sari and hardware stores. The system was built with PHP using the Laravel framework, MySQL for the database, Bootstrap for the interface, and a browser-based QR scanner that works with ordinary smartphone cameras.

The system was evaluated by 35 respondents composed of store owners, cashiers and IT professionals using a questionnaire based on the ISO/IEC 25010 software quality model. The system obtained an overall weighted mean of 4.52, interpreted as Excellent, with functional suitability and usability rated highest. Partner stores reported that stock counts matched physical inventory more consistently after one month of use. The researchers recommend adding supplier management and offline support in future versions.
TEXT,
    ],
    [
        'title' => 'A Mobile Application for Real-Time Jeepney Route Tracking Using GPS',
        'program' => 'BSCS',
        'year' => 2019,
        'status' => 'approved',
        'keywords' => ['GPS', 'jeepney', 'mobile application', 'real-time tracking', 'public transportation'],
        'abstract' => <<<'TEXT'
Commuters who rely on jeepneys often wait at stops without knowing when the next vehicle will arrive or whether it still has available seats. This uncertainty contributes to long waiting times and crowding during peak hours. The study aimed to design and develop an Android application that displays the real-time location of participating jeepneys along selected routes, estimates arrival times, and allows drivers to indicate seat availability.

The Rapid Application Development model was used to build and refine prototypes with input from a local transport cooperative. The driver and commuter applications were developed in Kotlin, with Firebase Realtime Database for location updates and the Google Maps SDK for route display. Arrival times were estimated from the vehicle's current position, average speed on each road segment, and historical travel data collected during the testing period.

A pilot test was conducted on two routes with ten drivers and fifty commuters. The application was evaluated using the ISO/IEC 25010 quality characteristics of functional suitability, performance efficiency, usability and reliability, obtaining an overall mean of 4.41, interpreted as Very Good. The average difference between estimated and actual arrival times was 2.8 minutes. The study recommends integration with fare payment and expansion to more routes.
TEXT,
    ],
    [
        'title' => 'Sentiment Analysis of Filipino and English Tweets on Online Distance Learning Using Naive Bayes and Support Vector Machine',
        'program' => 'BSCS',
        'year' => 2020,
        'status' => 'approved',
        'keywords' => ['sentiment analysis', 'natural language processing', 'Naive Bayes', 'support vector machine', 'Taglish', 'online learning'],
        'abstract' => <<<'TEXT'
The shift to online distance learning during the COVID-19 pandemic generated extensive public discussion on social media, much of it written in a mix of Filipino and English. Understanding these sentiments can help schools and policymakers identify common concerns of students and parents. This study aimed to classify the sentiment of Taglish tweets about online distance learning and to compare the performance of Naive Bayes and Support Vector Machine classifiers.

Following the CRISP-DM methodology, the researchers collected 12,400 public tweets posted between June and October 2020. After removing duplicates and irrelevant posts, 8,150 tweets were manually labeled as positive, negative or neutral by three annotators. Preprocessing included normalization of slang and contractions, removal of stop words in both languages, and TF-IDF feature extraction. The models were implemented in Python using scikit-learn.

Using ten-fold cross-validation, the Support Vector Machine achieved an accuracy of 84.6% and a macro F1-score of 0.82, while Naive Bayes achieved 79.2% accuracy and a macro F1-score of 0.76. Negative tweets most frequently mentioned unstable internet connections, workload and the lack of devices. The researchers developed a simple web dashboard to visualize the results and recommend exploring transformer-based models for code-switched text.
TEXT,
    ],
    [
        'title' => 'Barangay Information Management System with SMS Notification for Local Barangay Offices',
        'program' => 'BSIS',
        'year' => 2018,
        'status' => 'approved',
        'keywords' => ['barangay', 'e-governance', 'information system', 'SMS notification', 'records management'],
        'abstract' => <<<'TEXT'
Many barangay offices still keep resident profiles, clearances and blotter records in paper logbooks, making document requests slow and records difficult to search. Residents also miss announcements because information is posted only on bulletin boards. This study aimed to develop a barangay information management system that digitizes resident records, automates the issuance of barangay clearances and certificates, and sends announcements and request updates through SMS.

The Waterfall model guided the development, beginning with interviews of barangay officials and observation of existing procedures in two partner barangays. The system was developed using PHP and MySQL, with a responsive interface for barangay staff and a GSM modem-based SMS gateway for notifications. Role-based access control was implemented to protect resident information in accordance with the Data Privacy Act of 2012.

The system was evaluated by 40 respondents, including barangay officials, staff, residents and IT experts, using a Likert-scale questionnaire based on ISO/IEC 25010. It received an overall weighted mean of 4.48, interpreted as Very Acceptable. The average time to issue a barangay clearance decreased from about 25 minutes to 7 minutes during the testing period. The researchers recommend adding online requests and integration with municipal systems.
TEXT,
    ],
    [
        'title' => 'IoT-Based Water Quality Monitoring System for Tilapia Fish Ponds Using Arduino and pH Sensors',
        'program' => 'BSIT',
        'year' => 2019,
        'status' => 'approved',
        'keywords' => ['Internet of Things', 'water quality monitoring', 'aquaculture', 'Arduino', 'sensors'],
        'abstract' => <<<'TEXT'
Tilapia farmers depend on manual water testing, which is done only a few times a week and often fails to detect sudden changes in water conditions that cause fish deaths. This study aimed to develop an Internet of Things based system that continuously monitors the pH level, temperature and turbidity of fish ponds and alerts farmers when readings fall outside safe ranges.

The researchers followed the prototyping model, building and testing successive versions of the device with a fish farm cooperative. The device used an Arduino Uno microcontroller, an ESP8266 Wi-Fi module, and pH, temperature and turbidity sensors housed in a waterproof enclosure. Readings were sent every five minutes to a cloud database and displayed on a mobile dashboard built with the Blynk platform, which also delivered push notifications.

Sensor accuracy was tested against a calibrated laboratory meter over fourteen days, with readings agreeing within an average of 96.8%. The system was also evaluated by 25 fish farmers and IT experts using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.36, interpreted as Very Good. Farmers reported earlier responses to low pH events. The study recommends adding dissolved oxygen sensors and solar power for remote ponds.
TEXT,
    ],
    [
        'title' => 'Lakbay: A 2D Educational Game for Teaching Philippine Geography to Grade 4 Learners',
        'program' => 'BSEMC',
        'year' => 2018,
        'status' => 'approved',
        'keywords' => ['educational game', 'game-based learning', 'Philippine geography', 'Unity', 'elementary education'],
        'abstract' => <<<'TEXT'
Grade 4 learners study the regions, provinces and landmarks of the Philippines, but teachers observe that memorizing these through lectures and worksheets leads to low engagement and retention. This study aimed to develop Lakbay, a 2D educational game in which learners travel across the country, answer questions about each region, and collect cultural items as rewards.

The game was developed using the Agile methodology in consultation with two Araling Panlipunan teachers who validated the content against the curriculum guide. It was built with the Unity game engine and C#, with original 2D artwork created in Krita and narration recorded in Filipino and English. The game includes a learner progress screen and a teacher view that summarizes scores per region.

A quasi-experimental pretest and posttest design was conducted with 60 Grade 4 learners from a public elementary school, divided into an experimental group that used the game and a control group that received traditional instruction. A paired t-test showed a significant improvement in the posttest scores of the experimental group (p < 0.05). Teachers and IT experts evaluated the game using an ISO/IEC 25010 based instrument, with an overall mean of 4.60, interpreted as Excellent.
TEXT,
    ],
    [
        'title' => 'Early Detection of Diabetic Retinopathy from Fundus Images Using Convolutional Neural Networks',
        'program' => 'BSCS',
        'year' => 2021,
        'status' => 'approved',
        'keywords' => ['deep learning', 'convolutional neural network', 'diabetic retinopathy', 'medical imaging', 'transfer learning'],
        'abstract' => <<<'TEXT'
Diabetic retinopathy is a leading cause of preventable blindness among people with diabetes, yet many patients in the Philippines are not screened regularly because of the limited number of ophthalmologists. Automated screening can help identify patients who need referral. This study aimed to develop a model that classifies the severity of diabetic retinopathy from retinal fundus images and to deploy it in a web application for screening support.

The researchers used the publicly available APTOS 2019 Blindness Detection dataset containing 3,662 labeled fundus images across five severity levels. Images were resized, normalized and enhanced using contrast-limited adaptive histogram equalization, and the dataset was balanced through augmentation. A ResNet50 model pretrained on ImageNet was fine-tuned using TensorFlow and Keras, and the trained model was served through a Flask web application.

On the held-out test set, the model achieved an accuracy of 91.3%, a sensitivity of 89.7% for referable cases, and a quadratic weighted kappa of 0.88. Five IT professionals and two medical practitioners evaluated the web application using ISO/IEC 25010, giving an overall mean of 4.42. The researchers emphasize that the system is intended to support, not replace, clinical diagnosis and recommend validation with local patient images.
TEXT,
    ],
    [
        'title' => 'Contact Tracing and Visitor Logbook System Using QR Codes for Commercial Establishments',
        'program' => 'BSIS',
        'year' => 2020,
        'status' => 'approved',
        'keywords' => ['contact tracing', 'QR code', 'COVID-19', 'data privacy', 'web application'],
        'abstract' => <<<'TEXT'
During the COVID-19 pandemic, establishments were required to record visitor information for contact tracing, but handwritten logbooks were slow, often illegible, and exposed personal information to other visitors. This study aimed to develop a web-based contact tracing system that allows visitors to register once, generate a personal QR code, and log their entry to participating establishments by scanning at the entrance.

The researchers used the Agile methodology and developed the system with PHP, MySQL and JavaScript, using a progressive web application so that it could run on low-end smartphones without installation. Establishment accounts can view their own visit logs, while authorized health officers can generate exposure reports for a given date range. Data retention rules and consent screens were designed in accordance with the Data Privacy Act of 2012.

The system was pilot tested in three small establishments over two weeks and evaluated by 45 respondents composed of visitors, establishment staff and IT experts using an ISO/IEC 25010 based questionnaire. It obtained an overall weighted mean of 4.37, interpreted as Very Good. Average entry recording time decreased from 48 seconds with paper logbooks to 9 seconds. The study recommends integration with local government health monitoring systems.
TEXT,
    ],
    [
        'title' => 'Online Appointment and Patient Records System for Rural Health Units',
        'program' => 'BSIT',
        'year' => 2021,
        'status' => 'approved',
        'keywords' => ['health information system', 'appointment scheduling', 'electronic medical records', 'rural health unit', 'web application'],
        'abstract' => <<<'TEXT'
Patients visiting rural health units often queue for hours before consultations, and health workers spend considerable time searching for paper records. This study aimed to develop an online appointment and patient records system that allows patients to book consultation slots, enables health workers to maintain electronic patient records, and generates reports required by the municipal health office.

The Agile Scrum framework was applied across five sprints, with requirements gathered through interviews with the municipal health officer, nurses and midwives of a partner rural health unit. The system was built using the Laravel framework, MySQL and Bootstrap, with SMS reminders for scheduled appointments. Access to patient records was restricted by role, and all record changes were logged to support accountability and data privacy.

The system was evaluated by 50 respondents, including health workers, patients and IT experts, using a questionnaire based on ISO/IEC 25010. It achieved an overall weighted mean of 4.55, interpreted as Excellent, with usability and functional suitability rated highest. Observation during the two-week pilot showed that average waiting time decreased from 2.4 hours to about 50 minutes. The researchers recommend adding telemedicine features and offline synchronization for areas with unstable connectivity.
TEXT,
    ],
    [
        'title' => 'An Augmented Reality Mobile Application for Exploring the Heritage Sites of Intramuros',
        'program' => 'BSEMC',
        'year' => 2020,
        'status' => 'approved',
        'keywords' => ['augmented reality', 'cultural heritage', 'mobile application', 'Unity', 'tourism'],
        'abstract' => <<<'TEXT'
Visitors to Intramuros often walk past historical structures without understanding their significance because printed markers provide limited information and guided tours are not always available. This study aimed to develop an augmented reality mobile application that overlays historical information, 3D reconstructions and narrated stories on selected heritage sites when visitors point their smartphone cameras at them.

The researchers followed the Rapid Application Development model. Content for twelve sites was gathered from published historical references and reviewed by a history instructor. 3D models were created in Blender, and the application was developed in Unity using the Vuforia Engine for image and object recognition. A map view guides users along a suggested walking route, and an offline mode allows use without mobile data.

The application was evaluated by 40 respondents composed of students, local tourists and IT experts. Software quality was assessed using ISO/IEC 25010, while user experience was measured through a five-point Likert-scale survey. The application obtained an overall mean of 4.47, interpreted as Very Good, and 87% of respondents agreed that it improved their understanding of the sites. The study recommends adding more sites and multilingual narration for foreign visitors.
TEXT,
    ],
    [
        'title' => 'Phishing Website Detection Using Random Forest and URL-Based Features',
        'program' => 'BSCS',
        'year' => 2022,
        'status' => 'approved',
        'keywords' => ['cybersecurity', 'phishing detection', 'random forest', 'machine learning', 'browser extension'],
        'abstract' => <<<'TEXT'
Phishing websites that imitate banks, e-wallets and online shopping platforms have become a common threat to Filipino internet users, and many victims cannot distinguish fraudulent links from legitimate ones. This study aimed to develop a machine learning model that detects phishing websites using features extracted from URLs and page structure, and to deliver it through a browser extension that warns users before they enter credentials.

The researchers compiled a dataset of 11,000 URLs from public phishing feeds and lists of popular legitimate websites. Thirty features were extracted, including URL length, the presence of IP addresses, the number of subdomains, domain age and the use of HTTPS. Random Forest, Decision Tree and Logistic Regression classifiers were trained in Python using scikit-learn, and the best model was exposed through a Flask API consumed by a Chrome extension.

Random Forest achieved the best performance, with an accuracy of 96.1%, a precision of 95.4% and a recall of 96.8% on the test set. The extension was evaluated by 30 students and IT professionals using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.44, interpreted as Very Good. The researchers recommend periodic retraining to keep up with new phishing techniques.
TEXT,
    ],
    [
        'title' => 'Data Analytics Dashboard for Enrollment Forecasting Using Time Series Analysis',
        'program' => 'BSIS',
        'year' => 2022,
        'status' => 'approved',
        'keywords' => ['data analytics', 'time series forecasting', 'ARIMA', 'dashboard', 'decision support'],
        'abstract' => <<<'TEXT'
Academic offices plan sections, faculty loads and classroom assignments based on expected enrollment, but projections are often made manually from the previous year's figures. Inaccurate estimates lead to overcrowded classes or underused resources. This study aimed to develop a data analytics dashboard that forecasts enrollment per program and year level and presents historical trends to support planning decisions.

The study followed the CRISP-DM methodology. Ten years of anonymized enrollment summaries were cleaned and aggregated per semester. ARIMA and Holt-Winters exponential smoothing models were built in Python using the statsmodels library, and the model with the lower error for each program was selected automatically. Forecasts and historical data were presented in a web dashboard developed with Laravel and Chart.js, with filters for program, year level and semester.

The ARIMA models achieved a mean absolute percentage error of 6.8% on the most recent two years of data, compared with 11.5% for the previous manual projections. The dashboard was evaluated by 20 respondents, including registrar staff, program chairs and IT experts, using an ISO/IEC 25010 based instrument, obtaining an overall mean of 4.40, interpreted as Very Good. The researchers recommend including external factors such as tuition changes in future models.
TEXT,
    ],
    [
        'title' => 'Smart Parking Availability System Using Ultrasonic Sensors and a Mobile Application',
        'program' => 'BSIT',
        'year' => 2022,
        'status' => 'approved',
        'keywords' => ['Internet of Things', 'smart parking', 'ultrasonic sensor', 'ESP32', 'mobile application'],
        'abstract' => <<<'TEXT'
Drivers in crowded commercial and campus parking areas spend considerable time circling to find an available slot, which adds to congestion and fuel consumption. This study aimed to develop a smart parking system that detects the occupancy of individual parking slots and displays real-time availability on a mobile application and an entrance display board.

The prototyping model was used to develop and refine the hardware and software components. Each slot was fitted with an HC-SR04 ultrasonic sensor connected to an ESP32 microcontroller, which sent occupancy changes to Firebase Realtime Database. A cross-platform mobile application was built with Flutter to show a live map of the parking area, while an LED matrix at the entrance displayed the number of free slots per level.

The prototype was installed in a twelve-slot section of a parking area for one week. Detection accuracy, computed by comparing system readings with manual observation, reached 98.2%. The system was evaluated by 30 drivers, parking staff and IT experts using an ISO/IEC 25010 based questionnaire and obtained an overall mean of 4.43, interpreted as Very Good. The study recommends adding slot reservation and license plate recognition in future work.
TEXT,
    ],
    [
        'title' => 'Development of an Interactive 3D Virtual Laboratory for Senior High School Chemistry Experiments',
        'program' => 'BSEMC',
        'year' => 2022,
        'status' => 'approved',
        'keywords' => ['virtual laboratory', '3D simulation', 'chemistry education', 'Unity', 'senior high school'],
        'abstract' => <<<'TEXT'
Many senior high schools lack complete laboratory equipment and chemicals, and safety concerns limit the experiments that students can perform. During remote learning, laboratory activities were often replaced by videos or worksheets. This study aimed to develop an interactive 3D virtual laboratory that allows STEM students to perform selected general chemistry experiments, observe reactions, and record results in a guided laboratory notebook.

The ADDIE instructional design model guided the development. Eight experiments were selected with two chemistry teachers based on the curriculum guide. Laboratory equipment was modeled in Blender, and the simulation was built in Unity with C#, including step-by-step instructions, safety prompts and randomized measurement values to discourage copying of results.

The virtual laboratory was evaluated by five teachers and IT experts using ISO/IEC 25010, obtaining an overall mean of 4.52, interpreted as Excellent. A five-point Likert-scale survey of 45 Grade 11 STEM students showed high agreement that the application was engaging and easy to use, with a mean of 4.48. A comparison of quiz scores before and after use showed a significant improvement (p < 0.05). The researchers recommend adding collaborative experiments and support for low-end devices.
TEXT,
    ],
    [
        'title' => 'Filipino Sign Language Recognition Using MediaPipe and Long Short-Term Memory Networks',
        'program' => 'BSCS',
        'year' => 2023,
        'status' => 'approved',
        'keywords' => ['Filipino Sign Language', 'gesture recognition', 'LSTM', 'MediaPipe', 'assistive technology', 'deep learning'],
        'abstract' => <<<'TEXT'
Communication barriers between the Deaf community and hearing individuals persist in schools, offices and public services because few people understand Filipino Sign Language. This study aimed to develop a system that recognizes common Filipino Sign Language signs from webcam video and converts them into text in real time.

The researchers collected an original dataset of 30 frequently used signs, including greetings, numbers and basic requests, with 40 video sequences per sign performed by eight volunteer signers. MediaPipe Holistic was used to extract hand, face and pose landmarks from each frame, and the landmark sequences were used to train a Long Short-Term Memory network in TensorFlow. The model was integrated into a desktop application built with Python that displays the recognized words as captions.

The model achieved a test accuracy of 93.7% and an average recognition time of 0.4 seconds per sign. Usability was evaluated by 20 respondents, including Deaf volunteers, sign language interpreters and IT experts, using a five-point Likert-scale survey based on ISO/IEC 25010 usability criteria, with an overall mean of 4.35, interpreted as Very Good. The study recommends expanding the vocabulary and supporting continuous sentence-level recognition.
TEXT,
    ],
    [
        'title' => 'Document Request and Tracking System for the Office of the Registrar',
        'program' => 'BSIS',
        'year' => 2023,
        'status' => 'approved',
        'keywords' => ['document tracking', 'registrar', 'workflow automation', 'web application', 'e-services'],
        'abstract' => <<<'TEXT'
Students and alumni requesting transcripts, certificates and diplomas must usually visit the registrar's office several times to file requests, pay fees and claim documents, without knowing the status of their requests in between. This study aimed to develop a web-based system for submitting document requests online, paying through an online payment gateway, and tracking each request from evaluation to release.

The researchers used the Agile methodology and conducted interviews and process mapping with registrar staff to identify bottlenecks in the existing workflow. The system was developed with the Laravel framework, MySQL and Tailwind CSS, with email notifications at each status change and a staff dashboard that assigns requests and monitors processing times. Clearance verification with other offices was integrated as a configurable approval step.

The system was evaluated by 60 respondents composed of students, alumni, registrar staff and IT experts using a questionnaire based on ISO/IEC 25010, obtaining an overall weighted mean of 4.58, interpreted as Excellent. Simulated processing of 200 requests showed that the average turnaround time could be reduced from five working days to two. The researchers recommend adding digital signatures and courier delivery options.
TEXT,
    ],
    [
        'title' => 'A Chatbot for Student Inquiries Using Natural Language Processing and the Rasa Framework',
        'program' => 'BSIT',
        'year' => 2024,
        'status' => 'approved',
        'keywords' => ['chatbot', 'natural language processing', 'Rasa', 'student services', 'conversational AI'],
        'abstract' => <<<'TEXT'
Student service offices receive a high volume of repetitive inquiries about enrollment schedules, requirements, fees and office hours, especially at the start of each semester. Staff cannot respond to messages outside office hours, which leaves students waiting for basic information. This study aimed to develop a chatbot that answers frequently asked questions in English and Filipino and refers complex concerns to the appropriate office.

The Agile methodology was used across four iterations. The researchers gathered and categorized 1,350 sample inquiries from student service offices and social media pages into 42 intents. The chatbot was developed using the open-source Rasa framework with a DIET classifier, and a web chat widget was built with React and embedded in a sample student portal. Unanswered questions were logged for staff review and used to expand the training data.

The intent classification model achieved an F1-score of 0.91 on the test set. The chatbot was evaluated by 50 students, staff members and IT experts using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.46, interpreted as Very Good. During a one-week pilot, the chatbot resolved 78% of conversations without staff assistance. The study recommends integration with the enrollment system for personalized answers.
TEXT,
    ],
    [
        'title' => 'Bantay Baha: A Flood Preparedness Serious Game for Disaster Risk Reduction Education',
        'program' => 'BSEMC',
        'year' => 2024,
        'status' => 'approved',
        'keywords' => ['serious game', 'disaster risk reduction', 'flood preparedness', 'game-based learning', 'Unity'],
        'abstract' => <<<'TEXT'
The Philippines experiences frequent typhoons and flooding, yet many students are unfamiliar with proper preparedness and evacuation procedures. Disaster risk reduction lessons are often delivered through lectures and posters that do not let learners practice decision making. This study aimed to develop Bantay Baha, a serious game in which players prepare a household emergency kit, respond to official warning signals, and evacuate safely as floodwaters rise.

The game was designed using the Mechanics, Dynamics and Aesthetics framework and developed through the Agile methodology. Content was based on public disaster preparedness guidelines and reviewed by a municipal disaster risk reduction officer. The game was built in Unity with C#, using stylized 3D environments modeled in Blender and audio cues based on local warning systems.

A one-group pretest and posttest design was conducted with 50 Grade 8 students. Results of a paired t-test showed a significant increase in preparedness knowledge scores after gameplay (p < 0.05). The game was also evaluated by teachers, a disaster risk reduction officer and IT experts using an ISO/IEC 25010 based instrument, with an overall mean of 4.50, interpreted as Excellent. The researchers recommend adding earthquake and fire scenarios.
TEXT,
    ],
    [
        'title' => 'Rice Leaf Disease Detection Using YOLOv8 on a Mobile Platform',
        'program' => 'BSCS',
        'year' => 2024,
        'status' => 'approved',
        'keywords' => ['computer vision', 'object detection', 'YOLOv8', 'rice leaf disease', 'agriculture', 'mobile application'],
        'abstract' => <<<'TEXT'
Rice diseases such as bacterial leaf blight, brown spot and leaf blast can significantly reduce harvests if not identified early, but many farmers have limited access to agricultural technicians. This study aimed to develop a mobile application that detects and localizes common rice leaf diseases from photos taken in the field and provides basic management recommendations.

The researchers combined a public rice leaf disease dataset with 1,200 images captured from partner farms, producing 4,800 annotated images across four disease classes and healthy leaves. A YOLOv8 object detection model was trained using the Ultralytics library in Python, then converted to TensorFlow Lite for on-device inference. The mobile application was developed with Flutter and works offline, storing detection history for later review by agricultural technicians.

The model achieved a mean average precision of 0.89 at an intersection-over-union threshold of 0.5, with an average inference time of 180 milliseconds on a mid-range smartphone. The application was evaluated by 30 farmers, agricultural technicians and IT experts using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.39, interpreted as Very Good. The study recommends expanding the dataset to include pest damage and nutrient deficiencies.
TEXT,
    ],
    [
        'title' => 'Business Permit and Licensing Information System with Online Payment for Municipal Governments',
        'program' => 'BSIS',
        'year' => 2025,
        'status' => 'approved',
        'keywords' => ['e-governance', 'business permit', 'local government unit', 'online payment', 'information system'],
        'abstract' => <<<'TEXT'
Business owners applying for or renewing permits at municipal offices often visit several departments, submit the same documents repeatedly, and wait in long queues during the January renewal period. This study aimed to develop a business permit and licensing information system that allows online application and renewal, routes applications to the required departments for assessment, and accepts payment through an online gateway.

The researchers applied the Agile methodology and aligned the process design with the requirements of the Ease of Doing Business and Efficient Government Service Delivery Act. Requirements were gathered from the business permit and licensing office, treasury and zoning staff of a partner municipality. The system was developed with Laravel, MySQL and Vue.js, and includes an applicant portal, a department assessment module and a management dashboard with processing-time reports.

The system was evaluated by 55 respondents, including municipal employees, business owners and IT experts, using a questionnaire based on ISO/IEC 25010. It received an overall weighted mean of 4.49, interpreted as Very Good. Simulated renewal processing showed a reduction in the number of office visits from four to one. The researchers recommend integration with national business registration databases.
TEXT,
    ],
    [
        'title' => 'Network Intrusion Detection System for Small Campus Networks Using Snort and Machine Learning',
        'program' => 'BSIT',
        'year' => 2025,
        'status' => 'approved',
        'keywords' => ['intrusion detection', 'network security', 'Snort', 'machine learning', 'anomaly detection'],
        'abstract' => <<<'TEXT'
Small schools and organizations often lack dedicated security personnel and rely only on basic firewalls, leaving their networks vulnerable to scanning, brute-force and denial-of-service attacks. Signature-based tools detect known attacks but miss new patterns. This study aimed to develop a hybrid intrusion detection system that combines Snort signature rules with a machine learning model for anomaly detection, presented through a simple monitoring dashboard.

The researchers followed the Waterfall model. Snort was configured as the signature-based component, while network flow features were extracted using CICFlowMeter. An XGBoost classifier was trained in Python on the public CIC-IDS2017 dataset and supplemented with traffic captured in an isolated laboratory testbed. Alerts from both components were stored in a database and displayed on a web dashboard with email notifications for high-severity events.

In testbed experiments using simulated attacks, the hybrid system achieved a detection rate of 97.4% with a false positive rate of 2.1%, outperforming Snort alone, which detected 81.6% of attacks. The system was evaluated by 15 network administrators and IT experts using ISO/IEC 25010, obtaining an overall mean of 4.41, interpreted as Very Good. The study recommends automated response actions and periodic model retraining.
TEXT,
    ],
    [
        'title' => 'Predicting Student Academic Risk Using Gradient Boosting on Learning Management System Activity Data',
        'program' => 'BSCS',
        'year' => 2026,
        'status' => 'approved',
        'keywords' => ['educational data mining', 'predictive analytics', 'gradient boosting', 'at-risk students', 'learning analytics'],
        'abstract' => <<<'TEXT'
Students who fall behind in their courses are often identified only after midterm grades are released, when it may be too late for effective intervention. Learning management systems record detailed activity data that could reveal early warning signs. This study aimed to develop a predictive model that identifies students at risk of failing a course within the first five weeks of the semester and to present the results to advisers through an explainable dashboard.

Following the CRISP-DM methodology, the researchers used anonymized activity logs and grades of 1,200 students across 24 course sections, with approval from the data privacy officer. Features included login frequency, assignment submission timeliness, quiz attempts and forum participation. Logistic Regression, Random Forest and XGBoost models were compared using Python, and SHAP values were used to explain individual predictions.

XGBoost achieved the best results, with an area under the ROC curve of 0.88 and a recall of 0.81 for at-risk students. The adviser dashboard, built with Laravel and Chart.js, was evaluated by 18 faculty advisers and IT experts using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.45, interpreted as Very Good. The researchers recommend a controlled study on the effect of early interventions.
TEXT,
    ],
    [
        'title' => 'Development of a Virtual Reality Campus Orientation Tour for Incoming First-Year Students',
        'program' => 'BSEMC',
        'year' => 2026,
        'status' => 'pending',
        'keywords' => ['virtual reality', 'campus orientation', '3D modeling', 'Unity', 'immersive learning'],
        'abstract' => <<<'TEXT'
Incoming first-year students, especially those from provinces, often have difficulty locating buildings, offices and facilities during their first weeks on campus, and physical orientation tours can accommodate only a limited number of students. This study aimed to develop a virtual reality campus orientation tour that lets students explore a 3D model of the campus, visit key offices, and learn about student services before classes begin.

The Rapid Application Development model was used to iteratively build and test the experience with student volunteers and the student affairs office. Campus buildings were modeled in Blender based on floor plans and reference photos, and the experience was developed in Unity for standalone VR headsets, with a desktop mode for students without headsets. Interactive hotspots provide short videos and descriptions of each office.

The application was evaluated by 40 incoming students, student affairs staff and IT experts. Software quality was measured using ISO/IEC 25010, and presence and comfort were assessed through a five-point Likert-scale survey. The application obtained an overall mean of 4.43, interpreted as Very Good, with low reported motion discomfort. The researchers recommend adding a guided narration mode and accessibility options for students with mobility impairments.
TEXT,
    ],
    [
        'title' => 'Senior Citizen and PWD Benefits Management System with Biometric Verification for City Social Welfare Offices',
        'program' => 'BSIS',
        'year' => 2026,
        'status' => 'pending',
        'keywords' => ['social welfare', 'biometric verification', 'senior citizens', 'persons with disability', 'information system'],
        'abstract' => <<<'TEXT'
City social welfare offices manage registration, identification cards and the release of financial assistance for senior citizens and persons with disability, but reliance on paper records leads to duplicate claims, long queues and difficulty verifying beneficiaries. This study aimed to develop a benefits management system that maintains a centralized beneficiary registry, verifies identity through fingerprint scanning during benefit release, and generates reports for auditing.

The researchers used the Agile Scrum framework with requirements gathered from the social welfare officer and staff of a partner city office. The system was developed with Laravel and MySQL, and a desktop client written in C# was used to interface with USB fingerprint scanners. Sensitive data were encrypted at rest, and access was limited by role in compliance with the Data Privacy Act of 2012.

The system was evaluated by 45 respondents composed of social welfare staff, beneficiaries and IT experts using a questionnaire based on ISO/IEC 25010. It obtained an overall weighted mean of 4.51, interpreted as Excellent. During a simulated payout for 300 beneficiaries, average verification time per person was 35 seconds and no duplicate claims were recorded. The study recommends integration with national identification systems.
TEXT,
    ],
    [
        'title' => 'Online Food Ordering and Queue Management System for a University Canteen',
        'program' => 'BSIT',
        'year' => 2025,
        'status' => 'rejected',
        'remarks' => 'The submitted PDF does not include the signed approval sheet from the adviser and panel members. Please also revise Chapter 3 to describe the evaluation instrument, sampling technique and respondents in detail, then resubmit the complete final manuscript with all appendices.',
        'keywords' => ['online ordering', 'queue management', 'web application', 'canteen', 'e-commerce'],
        'abstract' => <<<'TEXT'
Students and employees often spend much of their lunch break waiting in long queues at the university canteen, and vendors have difficulty preparing orders efficiently during peak hours. This study aimed to develop an online food ordering and queue management system that allows customers to view menus, place and pay for orders in advance, and receive a notification when their food is ready for pickup.

The Agile methodology was used to develop the system in close coordination with four canteen concessionaires. The customer interface was built as a progressive web application using Laravel and Vue.js, with MySQL for data storage. Vendors use a tablet-based order board that displays incoming orders by pickup time, and an inventory module alerts vendors when ingredients for popular items are running low.

The system was evaluated by 80 respondents composed of students, employees, concessionaires and IT experts using a questionnaire based on ISO/IEC 25010. It obtained an overall weighted mean of 4.47, interpreted as Very Good. During a three-day pilot, the average waiting time at pickup counters decreased from 14 minutes to 5 minutes. The researchers recommend adding cashless campus wallet integration and nutritional information for menu items.
TEXT,
    ],
    [
        'title' => 'Fake News Detection for Philippine Online News Articles Using Bidirectional Encoder Representations from Transformers',
        'program' => 'BSCS',
        'year' => 2026,
        'status' => 'rejected',
        'remarks' => 'The uploaded file appears to be a draft that still contains tracked changes and reviewer comments. The accuracy reported in the abstract (92.4%) does not match the result in Chapter 4 (89.2%). Please reconcile the results, remove all comments, and submit the clean final copy.',
        'keywords' => ['fake news detection', 'BERT', 'natural language processing', 'transformers', 'misinformation'],
        'abstract' => <<<'TEXT'
The rapid spread of false and misleading news articles on social media platforms poses a serious challenge to public discourse in the Philippines, particularly during elections and emergencies. Manual fact-checking cannot keep pace with the volume of content shared daily. This study aimed to develop a model that classifies Philippine online news articles written in English and Filipino as credible or fake, and to provide a browser tool that displays a credibility score for articles being read.

The researchers compiled a dataset of 9,600 articles from established news outlets and from websites flagged by independent fact-checking organizations. Articles were cleaned, deduplicated and split by publication date to avoid information leakage. A multilingual BERT model was fine-tuned using the Hugging Face Transformers library in Python and compared with a TF-IDF and Logistic Regression baseline.

The fine-tuned model achieved an accuracy of 92.4% and an F1-score of 0.91, compared with 84.7% accuracy for the baseline. The browser tool was evaluated by 35 students, journalists and IT experts using an ISO/IEC 25010 based questionnaire, obtaining an overall mean of 4.38, interpreted as Very Good. The study recommends explainable outputs that highlight the passages influencing each prediction.
TEXT,
    ],
];
