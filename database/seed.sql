USE licensure_reviewer;

INSERT IGNORE INTO courses (name, code, description) VALUES
('Bachelor of Elementary Education', 'BEEd', 'Licensure Examination for Professional Teachers — Elementary level.'),
('Bachelor of Secondary Education — English', 'BSEd-ENG', 'Secondary teacher licensure review, English major.'),
('Bachelor of Secondary Education — Mathematics', 'BSEd-MATH', 'Secondary teacher licensure review, Mathematics major.'),
('Bachelor of Secondary Education — Science', 'BSEd-SCI', 'Secondary teacher licensure review, Science major.'),
('Bachelor of Secondary Education — Filipino', 'BSEd-FIL', 'Secondary teacher licensure review, Filipino major.'),
('Bachelor of Secondary Education — Social Studies', 'BSEd-SOC', 'Secondary teacher licensure review, Social Studies major.'),
('BS Criminology', 'BSCRIM', 'Professional board examination review for criminologists.'),
('BS Nursing', 'BSN', 'Professional board examination review for nurses.'),
('BS Accountancy', 'BSA', 'Professional board examination review for certified public accountants.'),
('BS Civil Engineering', 'BSCE', 'Professional board examination review for civil engineers.'),
('BS Electrical Engineering', 'BSEE', 'Professional board examination review for electrical engineers.'),
('BS Mechanical Engineering', 'BSME', 'Professional board examination review for mechanical engineers.'),
('BS Pharmacy', 'BSPH', 'Professional board examination review for pharmacists.'),
('BS Psychology — Psychometrician', 'BSP', 'Professional board examination review for psychometricians.'),
('BS Agriculture', 'BSAG', 'Professional board examination review for agriculturists.'),
('BS Social Work', 'BSSW', 'Professional board examination review for social workers.'),
('BS Architecture', 'BSARCH', 'Professional board examination review for architects.'),
('BS Fisheries', 'BSF', 'Professional board examination review for fisheries professionals.'),
('BS Forestry', 'BSFOR', 'Professional board examination review for foresters.'),
('BS Midwifery', 'BSMW', 'Professional board examination review for midwives.');

INSERT IGNORE INTO subjects (course_id, name, category)
SELECT id, 'General Education', 'gen_ed' FROM courses
WHERE code IN ('BEEd', 'BSEd-ENG', 'BSEd-MATH', 'BSEd-SCI', 'BSEd-FIL', 'BSEd-SOC');

INSERT IGNORE INTO subjects (course_id, name, category)
SELECT id, 'Professional Education', 'prof_ed' FROM courses
WHERE code IN ('BEEd', 'BSEd-ENG', 'BSEd-MATH', 'BSEd-SCI', 'BSEd-FIL', 'BSEd-SOC');

INSERT IGNORE INTO subjects (course_id, name, category)
SELECT id, 'Elementary Education Major', 'major' FROM courses WHERE code = 'BEEd';

INSERT IGNORE INTO subjects (course_id, name, category)
SELECT id, CONCAT('Major — ', CASE code
    WHEN 'BSEd-ENG' THEN 'English'
    WHEN 'BSEd-MATH' THEN 'Mathematics'
    WHEN 'BSEd-SCI' THEN 'Science'
    WHEN 'BSEd-FIL' THEN 'Filipino'
    WHEN 'BSEd-SOC' THEN 'Social Studies'
END), 'major'
FROM courses
WHERE code IN ('BSEd-ENG', 'BSEd-MATH', 'BSEd-SCI', 'BSEd-FIL', 'BSEd-SOC');

INSERT IGNORE INTO subjects (course_id, name, category)
SELECT id, 'Board Major Subjects', 'major' FROM courses
WHERE code IN ('BSCRIM', 'BSN', 'BSA', 'BSCE', 'BSEE', 'BSME', 'BSPH', 'BSP', 'BSAG', 'BSSW', 'BSARCH', 'BSF', 'BSFOR', 'BSMW');

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'A teacher asks learners to compare two possible solutions, explain their reasoning, and revise their work after peer feedback. Which learning outcome is most directly emphasized?',
       'Memorizing facts without applying them',
       'Analyzing ideas and evaluating evidence',
       'Repeating a procedure exactly as modeled',
       'Finishing a task as quickly as possible',
       'B',
       'Comparing solutions, supporting judgments with reasons, and revising from feedback engage analysis and evaluation.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BEEd' AND s.category = 'prof_ed' AND s.name = 'Professional Education'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id);

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'A class survey records the number of books read by each learner. Which measure identifies the value that occurs most often?',
       'Mean',
       'Median',
       'Mode',
       'Range',
       'C',
       'The mode is the value with the highest frequency in a data set.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BEEd' AND s.category = 'gen_ed' AND s.name = 'General Education'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id);

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'Which classroom practice best supports formative assessment?',
       'Giving a final examination only at the end of the term',
       'Using brief checks for understanding to adjust the next lesson',
       'Assigning the same grade to every learner',
       'Avoiding feedback until all units are completed',
       'B',
       'Formative assessment provides evidence during instruction so teaching and learning can be adjusted.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BEEd' AND s.category = 'prof_ed' AND s.name = 'Professional Education'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id AND q.prompt LIKE 'Which classroom practice best supports formative assessment%');

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'A learner can solve a problem with a guiding question but not yet independently. In Vygotsky''s theory, this supported range is the:',
       'Zone of proximal development',
       'Classical conditioning interval',
       'Law of effect',
       'Period of sensory adaptation',
       'A',
       'The zone of proximal development describes tasks a learner can accomplish with appropriate guidance but not yet alone.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BEEd' AND s.category = 'prof_ed' AND s.name = 'Professional Education'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id AND q.prompt LIKE 'A learner can solve a problem%');

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'Which sentence uses a clear subject–verb agreement?',
       'The collection of maps are on the table.',
       'Each of the applicants have a portfolio.',
       'The committee meets every Thursday.',
       'Neither the coach nor the players was ready.',
       'C',
       'The singular collective noun committee takes the singular verb meets. In the other options, the verb does not agree with its subject.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BSEd-ENG' AND s.category = 'major'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id);

INSERT INTO questions (subject_id, prompt, choice_a, choice_b, choice_c, choice_d, correct_choice, explanation)
SELECT s.id,
       'If f(x) = 2x + 3, what is f(4)?',
       '8',
       '10',
       '11',
       '14',
       'C',
       'Substitute x = 4: f(4) = 2(4) + 3 = 11.'
FROM subjects s JOIN courses c ON c.id = s.course_id
WHERE c.code = 'BSEd-MATH' AND s.category = 'major'
AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.subject_id = s.id);
