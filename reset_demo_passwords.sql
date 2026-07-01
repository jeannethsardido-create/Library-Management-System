USE csucc_library;

UPDATE users
SET password_hash = '$2y$10$vUOwZYrsfNooN9Of199YF.mCqbiBy3sxBr/v2szcdjq7hnkHVj2NG',
    status = 'active'
WHERE email IN (
    'admin@csucc.edu.ph',
    'librarian@csucc.edu.ph',
    'maria.santos@student.csucc.edu.ph'
);
