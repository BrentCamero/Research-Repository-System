SELECT u.id, u.email, u.name, u.school_id, s.name as school_name, u.role
FROM users u 
LEFT JOIN schools s ON u.school_id = s.id
WHERE u.email = 'dchen@acnhs.edu';
