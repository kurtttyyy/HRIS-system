const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../../resources/views/Admin/adminApplicant.blade.php'), 'utf8');
const visibility = source.match(/    const scheduleSelect = document.getElementById\('panel_interview_type'\);[\s\S]*?classList.toggle\('hidden', !canCreateSchedule\);/)[0];

test('unlocked Demo Teaching remains visible alongside finished interview history', () => {
    for (const [active, disabled, hidden] of [[null, false, false], [{ id: 2 }, false, true], [null, true, true]]) {
        let isHidden;
        const document = { getElementById: id => id === 'panel_interview_type'
            ? { value: 'Demo Teaching', disabled }
            : { classList: { toggle: (name, value) => { isHidden = value; } } } };
        new Function('document', 'activeApplicantInterviewSchedule', visibility)(document, () => active);
        assert.equal(isHidden, hidden);
    }
});

const openingPanel = source.match(/        if \(\s*openPassingDocumentPanel[\s\S]*?showFlexModal\('applicantModal'\);/)[0];

test('view applicant resumes the saved application stage', () => {
    for (const [status, expected] of [
        ['Initial Interview', 'interview'], ['Final Interview', 'interview'],
        ['Demo Teaching', 'interview'], ['Passing Document', 'documents'],
        ['Completed', 'documents'], ['Pending', 'profile'], ['Under Review', 'profile'],
    ]) {
        let panel = 'profile';
        new Function('data', 'openPassingDocumentPanel', 'openInterviewPanel', 'normalizeText',
            'showApplicantPassingDocumentPanel', 'showApplicantInterviewPanel', 'showFlexModal', openingPanel)(
            { status }, false, false, value => value.toLowerCase().trim(),
            () => { panel = 'documents'; }, () => { panel = 'interview'; }, () => {});
        assert.equal(panel, expected, status);
    }
});

test('finished interview shows recorded end time and date for overnight interviews', () => {
    const helper = source.match(/  function formatInterviewEndTime[\s\S]*?(?=  function getInterviewTimeParts)/)[0]
        .replace(/@json\(config\('app.timezone'\)\)/, "'Asia/Manila'");
    const format = new Function(`${helper}; return formatInterviewEndTime;`)();
    assert.equal(format('2026-10-30T15:42:00+08:00', '2026-10-30'), 'Ended at 3:42 PM');
    assert.equal(format('2026-10-31T00:15:00+08:00', '2026-10-30'), 'Ended on Oct 31, 2026 at 12:15 AM');
    assert.equal(format(null, '2026-10-30'), '');
    assert.equal(format('invalid', '2026-10-30'), '');
});
