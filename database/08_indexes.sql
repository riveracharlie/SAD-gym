DROP INDEX IF EXISTS idx_attendance_member_checkin;
CREATE INDEX idx_attendance_member_checkin
ON attendance (member_id, check_in DESC)
INCLUDE (attendance_id, check_out);

CREATE INDEX IF NOT EXISTS idx_attendance_open_sessions
ON attendance (member_id, check_in)
WHERE check_out IS NULL;

CREATE INDEX IF NOT EXISTS idx_attendance_checkin
ON attendance (check_in DESC);

DROP INDEX IF EXISTS idx_membership_member_status;
CREATE INDEX idx_membership_member_expiration
ON membership (member_id, expiration_date DESC)
INCLUDE (plan_id, start_date, status);

CREATE INDEX IF NOT EXISTS idx_payment_membership_datetime
ON payment (membership_id, payment_datetime DESC);

CREATE INDEX IF NOT EXISTS idx_member_active
ON member (member_id DESC)
WHERE archived_at IS NULL;

ANALYZE member;
ANALYZE attendance;
ANALYZE membership;
ANALYZE payment;