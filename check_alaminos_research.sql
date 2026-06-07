SELECT rp.id, rp.title, u.email, u.school_id, s.name as school_name, rp.status, rp.file_path
FROM research_papers rp
JOIN users u ON rp.user_id = u.id
JOIN schools s ON u.school_id = s.id
WHERE u.school_id = 2 AND rp.status = 'approved'
ORDER BY rp.id;
