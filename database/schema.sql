CREATE DATABASE IF NOT EXISTS incentive_management DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE incentive_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS incentive_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    form_fields TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    form_data TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_note TEXT,
    pdf_path VARCHAR(255),
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES incentive_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    recipient_email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('success', 'failed') DEFAULT 'success',
    error_message TEXT,
    FOREIGN KEY (application_id) REFERENCES applications(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin'),
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '张三', 'user');

INSERT INTO incentive_categories (name, description, form_fields) VALUES 
('年度优秀员工奖', '表彰在过去一年中表现卓越的员工', '[{"name":"nominee_name","label":"候选人姓名","type":"text","required":true},{"name":"department","label":"所在部门","type":"text","required":true},{"name":"achievements","label":"主要成就","type":"textarea","required":true},{"name":"nomination_reason","label":"推荐理由","type":"textarea","required":true},{"name":"years_of_service","label":"司龄（年）","type":"number","required":true}]'),
('创新贡献奖', '表彰在技术或业务创新方面做出突出贡献的团队或个人', '[{"name":"project_name","label":"项目名称","type":"text","required":true},{"name":"team_members","label":"团队成员","type":"text","required":true},{"name":"innovation_description","label":"创新描述","type":"textarea","required":true},{"name":"business_impact","label":"业务影响","type":"textarea","required":true},{"name":"implementation_date","label":"实施日期","type":"date","required":true}]'),
('客户服务之星', '表彰在客户服务方面表现优异的员工', '[{"name":"employee_name","label":"员工姓名","type":"text","required":true},{"name":"customer_feedback","label":"客户评价","type":"textarea","required":true},{"name":"service_cases","label":"服务案例","type":"textarea","required":true},{"name":"satisfaction_score","label":"满意度评分","type":"number","required":true}]'),
('学习成长奖', '表彰在个人成长和技能提升方面表现突出的员工', '[{"name":"employee_name","label":"员工姓名","type":"text","required":true},{"name":"certifications","label":"获得证书","type":"textarea","required":true},{"name":"training_completed","label":"完成培训","type":"textarea","required":true},{"name":"skill_improvement","label":"技能提升说明","type":"textarea","required":true}]');
