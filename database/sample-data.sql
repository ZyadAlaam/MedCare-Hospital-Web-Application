-- Fictional local demonstration data only.
USE hospital;
INSERT INTO doctor (`EMP_ID`,`Name`,`Phone number`,`Email`,`Salary`,`Speciality`) VALUES
(1,'Demo Doctor A','00000000000','doctor-a@example.invalid',0,'Cardiology'),
(2,'Demo Doctor B','00000000000','doctor-b@example.invalid',0,'Urology'),
(3,'Demo Doctor C','00000000000','doctor-c@example.invalid',0,'Cardiology');
INSERT INTO patient (`Patient_ID`,`Name`,`DOB`,`Gender`,`Username`,`Passwordd`) VALUES (1,'Demo Patient','2000-01-01','Unspecified','demo_patient','local-demo-only');
INSERT INTO manager (`Username`,`passwordd`) VALUES ('demo_manager','local-demo-only');
