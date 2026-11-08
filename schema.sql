CREATE TABLE caregiver (
  id INT NOT NULL AUTO_INCREMENT,
  firstname VARCHAR(255) NOT NULL,
  lastname VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  speciality VARCHAR(255) NOT NULL,
  workplace VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE (email)
);

CREATE TABLE patient (
  id INT NOT NULL AUTO_INCREMENT,
  firstname VARCHAR(255) NOT NULL,
  lastname VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE (email)
);

CREATE TABLE treatment (
  id INT NOT NULL AUTO_INCREMENT,
  start_date DATE NOT NULL,
  medication VARCHAR(255) NOT NULL,
  intake_time VARCHAR(255) NOT NULL,
  comment VARCHAR(255),
  id_patient INT NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE mood (
  id INT NOT NULL AUTO_INCREMENT,
  day DATE NOT NULL,
  value SMALLINT NOT NULL,
  comment VARCHAR(150),
  id_patient INT NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE appointment (
  id INT NOT NULL AUTO_INCREMENT,
  scheduled_at DATETIME NOT NULL,
  caregiver VARCHAR(255) NOT NULL,
  address VARCHAR(255) NOT NULL,
  id_patient INT NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE contact (
  id INT NOT NULL AUTO_INCREMENT,
  lastname VARCHAR(255) NOT NULL,
  speciality VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  phone VARCHAR(255),
  id_patient INT NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE access (
  status VARCHAR(255) NOT NULL,
  id_caregiver INT NOT NULL,
  id_patient INT NOT NULL,
  PRIMARY KEY (id_caregiver, id_patient)
);

ALTER TABLE treatment ADD CONSTRAINT fk_treatment_patient FOREIGN KEY (id_patient) REFERENCES patient(id) ON UPDATE NO ACTION ON DELETE NO ACTION;

ALTER TABLE mood ADD CONSTRAINT fk_mood_patient FOREIGN KEY (id_patient) REFERENCES patient(id) ON UPDATE NO ACTION ON DELETE NO ACTION;

ALTER TABLE appointment ADD CONSTRAINT fk_appointment_patient FOREIGN KEY (id_patient) REFERENCES patient(id) ON UPDATE NO ACTION ON DELETE NO ACTION;

ALTER TABLE contact ADD CONSTRAINT fk_contact_patient FOREIGN KEY (id_patient) REFERENCES patient(id) ON UPDATE NO ACTION ON DELETE NO ACTION;

ALTER TABLE access ADD CONSTRAINT fk_access_caregiver FOREIGN KEY (id_caregiver) REFERENCES caregiver(id) ON UPDATE NO ACTION ON DELETE NO ACTION;

ALTER TABLE access ADD CONSTRAINT fk_access_patient FOREIGN KEY (id_patient) REFERENCES patient(id) ON UPDATE NO ACTION ON DELETE NO ACTION;
