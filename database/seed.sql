-- Prasana Kumar A — Initial Portfolio Seed Data (Idempotent)
-- Note: Zero hardcoded admin passwords and zero fabricated certifications.

SET NAMES utf8mb4;

-- Profile
INSERT INTO profiles (
    id, full_name, headline, short_bio, full_bio,
    about_education, technical_interests, fellowship_journey, career_objectives,
    profile_image, email, location, availability_status, is_available
) VALUES (
    1,
    'Prasana Kumar A',
    'DevOps Engineer, QA Practitioner & Software Developer',
    'Tech4Good Fellow building reliable open-source infrastructure, Kubernetes deployments, CI/CD pipelines, monitoring stacks, and automated testing workflows.',
    'I am Prasana Kumar A, a Tech4Good Fellow working at the intersection of DevOps, software quality assurance, and full-stack web engineering. With a foundation in Computer Applications (BCA), I focus on building practical open-source deployments, container orchestration workflows, automated testing suites, and host observability pipelines.',
    'Completed a Bachelor of Computer Applications (BCA) at Don Bosco College Co-Ed, Yelagiri Hills in 2025 (70%), building a solid academic grounding in programming, relational databases, and software systems.',
    'Container orchestration with Docker and Kubernetes (K3s/Helm), Linux system administration, CI/CD automation with GitHub Actions, observability via Prometheus and Grafana, Frappe Framework deployments, and automated end-to-end testing.',
    'Joined the Tech4Good Community × Azim Premji Foundation fellowship in August 2025 (running through January 2027), working hands-on across software testing, Frappe Framework administration, Kubernetes/Helm packaging, CI/CD workflows, automated backups, and deployment documentation.',
    'Grow into a dependable DevOps and platform engineering role where infrastructure automation, reproducible deployments, observability, and software quality engineering reinforce each other.',
    NULL,
    'contact@prasanakumara.dev',
    'Tamil Nadu, India',
    'Tech4Good Fellow (Aug 2025 – Jan 2027)',
    1
) ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Skill Categories
INSERT INTO skill_categories (id, name, slug, description, icon, display_order, is_active) VALUES
(1, 'DevOps', 'devops', 'Containers, orchestration, Linux administration, version control, and CI/CD pipelines.', 'bi-hdd-network', 1, 1),
(2, 'Testing and QA', 'testing-and-qa', 'End-to-end automation, cross-browser verification, manual testing, and defect tracking.', 'bi-bug', 2, 1),
(3, 'Development', 'development', 'Backend and frontend application languages, web frameworks, and relational databases.', 'bi-code-slash', 3, 1),
(4, 'Monitoring', 'monitoring', 'System metrics collection, alerting pipelines, dashboards, and Linux host health tracking.', 'bi-activity', 4, 1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Skills (Zero invented percentages!)
INSERT INTO skills (id, category_id, name, icon, is_featured, display_order, is_active) VALUES
-- DevOps
(1, 1, 'Linux', 'bi-terminal', 1, 1, 1),
(2, 1, 'Docker', 'bi-box-seam', 1, 2, 1),
(3, 1, 'Docker Compose', 'bi-boxes', 0, 3, 1),
(4, 1, 'Kubernetes', 'bi-diagram-3', 1, 4, 1),
(5, 1, 'K3s', 'bi-hdd-rack', 0, 5, 1),
(6, 1, 'Helm', 'bi-compass', 1, 6, 1),
(7, 1, 'Git', 'bi-git', 0, 7, 1),
(8, 1, 'GitHub', 'bi-github', 0, 8, 1),
(9, 1, 'GitHub Actions', 'bi-lightning-charge', 1, 9, 1),
(10, 1, 'CI/CD', 'bi-arrow-repeat', 0, 10, 1),
-- Testing and QA
(11, 2, 'Cypress', 'bi-check2-square', 1, 1, 1),
(12, 2, 'BrowserStack', 'bi-window-stack', 0, 2, 1),
(13, 2, 'Manual Testing', 'bi-clipboard-check', 0, 3, 1),
(14, 2, 'Test Case Documentation', 'bi-file-earmark-check', 0, 4, 1),
(15, 2, 'Defect Reporting', 'bi-exclamation-triangle', 0, 5, 1),
-- Development
(16, 3, 'PHP', 'bi-filetype-php', 1, 1, 1),
(17, 3, 'JavaScript', 'bi-filetype-js', 0, 2, 1),
(18, 3, 'Node.js', 'bi-cpu', 0, 3, 1),
(19, 3, 'Frappe Framework', 'bi-grid-1x2', 1, 4, 1),
(20, 3, 'HTML', 'bi-filetype-html', 0, 5, 1),
(21, 3, 'CSS', 'bi-filetype-css', 0, 6, 1),
(22, 3, 'MySQL', 'bi-database', 1, 7, 1),
-- Monitoring
(23, 4, 'Prometheus', 'bi-speedometer2', 1, 1, 1),
(24, 4, 'Grafana', 'bi-bar-chart-line', 1, 2, 1),
(25, 4, 'Linux Monitoring', 'bi-heart-pulse', 0, 3, 1)
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Experience
INSERT INTO experiences (
    id, organization, role, location, employment_type, start_date, end_date,
    is_current, summary, responsibilities, display_order, is_visible
) VALUES (
    1,
    'Tech4Good Community × Azim Premji Foundation',
    'Tech4Good Fellow',
    'India',
    'Fellowship',
    '2025-08-01',
    '2027-01-31',
    1,
    'Contributing to open-source social-impact engineering across DevOps infrastructure, software testing, Frappe Framework workflows, and technical documentation.',
    "Software testing\nDevOps learning and implementation\nFrappe Framework\nKubernetes and Helm\nCI/CD learning\nBackup and restore automation\nMonitoring and deployment documentation",
    1,
    1
) ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Project Categories
INSERT INTO project_categories (id, name, slug, description, display_order, is_active) VALUES
(1, 'DevOps & Infrastructure', 'devops-infrastructure', 'Kubernetes, Helm, Docker registries, and automation tooling.', 1, 1),
(2, 'Monitoring & Reliability', 'monitoring-reliability', 'Observability, alerting, server telemetry, and backup automation.', 2, 1),
(3, 'Testing & QA', 'testing-qa', 'End-to-end automated testing suites and QA engineering workflows.', 3, 1),
(4, 'Enterprise & Web Apps', 'enterprise-web-apps', 'Frappe deployments and full-stack web engineering projects.', 4, 1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Initial Projects (Honest descriptions; zero fabricated metrics or client outcomes)
INSERT INTO projects (
    id, category_id, title, slug, short_description, description, tech_stack,
    thumbnail_path, github_url, live_url, status, start_date, completion_date,
    is_featured, is_visible, display_order
) VALUES
(
    1,
    1,
    'Whatomate Helm Chart',
    'whatomate-helm-chart',
    'Kubernetes Helm chart packaging for deploying and configuring the open-source Whatomate WhatsApp integration service.',
    'Designed a reusable Helm chart to package Whatomate workloads for Kubernetes environments, organizing deployments, services, ConfigMaps, Secrets, and environment configuration into repeatable templates for simpler cluster rollouts.',
    'Helm, Kubernetes, Docker, YAML, Linux',
    NULL,
    'https://github.com/PrasanaKumarA/WhatoMate',
    NULL,
    'completed',
    '2025-09-01',
    '2025-10-15',
    1,
    1,
    1
),
(
    2,
    3,
    'IdliStack Testing',
    'idlistack-testing',
    'Automated end-to-end Cypress test suite and structured QA workflow for validating IdliStack web application flows.',
    'Built an end-to-end Cypress testing suite covering core UI journeys, form validation, navigation checks, and defect documentation to support repeatable regression testing across application updates.',
    'Cypress, JavaScript, Manual Testing, QA Documentation',
    NULL,
    'https://github.com/PrasanaKumarA/Idlistack-testing-Cypress-',
    NULL,
    'completed',
    '2025-08-15',
    '2025-09-30',
    1,
    1,
    2
),
(
    3,
    4,
    'Frappe Kubernetes Deployment',
    'frappe-kubernetes-deployment',
    'Containerized deployment setup for running Frappe Framework applications with MariaDB and Redis on Kubernetes.',
    'Configured and documented Kubernetes deployment manifests and container workflows for Frappe Framework workloads, focusing on persistent storage, service discovery, database initialization, and maintainable operations.',
    'Frappe Framework, Kubernetes, Docker, MariaDB, Helm',
    NULL,
    'https://github.com/PrasanaKumarA/frappe-hrms',
    NULL,
    'in_progress',
    '2025-10-01',
    NULL,
    1,
    1,
    3
),
(
    4,
    2,
    'ServerPulse',
    'serverpulse',
    'Lightweight Linux server telemetry and health check utility focused on host resource visibility.',
    'Created a practical server health monitoring project designed to inspect CPU, memory, disk utilization, and service availability on Linux hosts for straightforward operational diagnostics.',
    'Linux, Bash, Node.js, System Monitoring',
    NULL,
    'https://github.com/PrasanaKumarA',
    NULL,
    'in_progress',
    '2025-11-01',
    NULL,
    0,
    1,
    4
),
(
    5,
    2,
    'Prometheus and Grafana Monitoring',
    'prometheus-and-grafana-monitoring',
    'Infrastructure monitoring stack using Prometheus, Grafana, Node Exporter, and Docker with automated alert notifications.',
    'Implemented a containerized observability stack combining Prometheus metric scraping, Node Exporter host telemetry, Grafana visualization dashboards, and webhook-based WhatsApp alert routing for CPU and RAM threshold events.',
    'Prometheus, Grafana, Node Exporter, Docker, Node.js, Linux',
    NULL,
    'https://github.com/PrasanaKumarA/grafana-prometheus-whatsapp-monitoring',
    NULL,
    'completed',
    '2025-10-10',
    '2025-11-20',
    1,
    1,
    5
),
(
    6,
    1,
    'Ansible Backup and Restore Automation',
    'ansible-backup-and-restore-automation',
    'Automated backup and restoration playbooks using Ansible for repeatable database and configuration recovery workflows.',
    'Developed structured Ansible automation tasks to create timestamped backups, verify archive integrity, and execute repeatable restoration procedures to reduce manual error during recovery drills.',
    'Ansible, Linux, Bash, MySQL/MariaDB, Automation',
    NULL,
    'https://github.com/PrasanaKumarA',
    NULL,
    'completed',
    '2025-11-05',
    '2025-11-28',
    1,
    1,
    6
),
(
    7,
    1,
    'Private Docker Registry',
    'private-docker-registry',
    'Self-hosted private container image registry secured with authentication and reverse proxy configuration.',
    'Set up a self-hosted private Docker Registry using Docker Compose and Nginx reverse proxy rules to manage internal container images with controlled access and TLS-ready proxy headers.',
    'Docker Registry, Docker Compose, Nginx, Linux',
    NULL,
    'https://github.com/PrasanaKumarA',
    NULL,
    'completed',
    '2025-09-20',
    '2025-10-05',
    0,
    1,
    7
)
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Education
INSERT INTO education (
    id, qualification, institution, location, start_year, end_year,
    score_label, score_value, description, display_order, is_visible
) VALUES (
    1,
    'Bachelor of Computer Applications (BCA)',
    'Don Bosco College Co-Ed',
    'Yelagiri Hills',
    2022,
    2025,
    'Percentage',
    '70%',
    'Undergraduate degree focused on programming fundamentals, database management systems, web development, and software engineering principles.',
    1,
    1
) ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Social Links
INSERT INTO social_links (id, platform, label, url, icon, display_order, is_visible) VALUES
(1, 'github', 'GitHub', 'https://github.com/PrasanaKumarA', 'bi-github', 1, 1),
(2, 'linkedin', 'LinkedIn', 'https://www.linkedin.com/in/prasanakumara/', 'bi-linkedin', 2, 1),
(3, 'youtube', 'YouTube', 'https://www.youtube.com/@PrasanaKumarA', 'bi-youtube', 3, 1),
(4, 'email', 'Email', 'mailto:contact@prasanakumara.dev', 'bi-envelope-fill', 4, 1)
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- Site Settings (SEO, General, Theme, Contact)
INSERT INTO site_settings (setting_key, setting_value, setting_group, setting_type) VALUES
('site_title', 'Prasana Kumar A | DevOps, QA & Software Engineering Portfolio', 'seo', 'text'),
('meta_description', 'Official portfolio of Prasana Kumar A — Tech4Good Fellow focused on DevOps, Kubernetes, Helm, Prometheus, Grafana, Cypress QA testing, PHP, and Frappe Framework.', 'seo', 'textarea'),
('meta_keywords', 'Prasana Kumar A, DevOps Engineer, Tech4Good Fellow, Kubernetes, Helm, Docker, Prometheus, Grafana, Cypress QA, PHP, Frappe Framework', 'seo', 'text'),
('og_title', 'Prasana Kumar A — DevOps & Software Engineering Portfolio', 'seo', 'text'),
('og_description', 'Explore infrastructure automation, Kubernetes deployments, observability stacks, QA testing suites, and full-stack software projects by Prasana Kumar A.', 'seo', 'textarea'),
('canonical_base_url', '', 'seo', 'url'),
('robots_index', '1', 'seo', 'boolean'),
('site_brand_name', 'Prasana Kumar A', 'general', 'text'),
('site_tagline', 'Engineering reliable systems, pipelines & quality software', 'general', 'text'),
('footer_text', 'Built with PHP & MySQL. Managed dynamically via Admin CMS.', 'general', 'text'),
('default_theme', 'dark', 'theme', 'select'),
('contact_enabled', '1', 'contact', 'boolean'),
('contact_intro', 'Have a question about DevOps infrastructure, software testing, or open-source collaboration? Send a message directly below.', 'contact', 'textarea'),
('show_certifications_section', '1', 'general', 'boolean')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
