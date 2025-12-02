<?php

namespace Controller;

use Model\Student;
use Model\Group;
use Model\Discipline;
use Model\StudentPerformance;
use Model\GroupDiscipline;
use Src\View;
use Src\Request;
use Src\Validator\Validator;

class DecanatController
{
    // ========== СТУДЕНТЫ ==========
    
    // Список студентов
    public function students(): string
    {
        $students = Student::with('group')->get();
        return (new View())->render('decanat.students', ['students' => $students]);
    }

    // Добавление студента
    public function add_student(Request $request): string
    {
        $groups = Group::all();
        
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'surname' => ['required', 'russian', 'not_number'],
                'name' => ['required', 'russian', 'not_number'],
                'patronymic' => ['required', 'russian', 'not_number'],
                'gender' => ['required'],
                'birthdate' => ['required'],
                'address' => ['required'],
                'group_id' => ['required', 'number']
            ], [
                'required' => 'Поле :field пусто',
                'russian' => 'Поле :field должно содержать только русский алфавит',
                'not_number' => 'Поле :field должно содержать только буквы',
                'number' => 'Поле :field должно быть числом'
            ]);

            if ($validator->fails()) {
                return new View('decanat.add_student', [
                    'groups' => $groups,
                    'message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
                ]);
            }

            if (Student::create($request->all())) {
                app()->route->redirect('/decanat/students');
            }
        }
        
        return new View('decanat.add_student', ['groups' => $groups]);
    }

    // ========== ГРУППЫ ==========
    
    // Список групп
    public function groups(): string
    {
        $groups = Group::with('students')->get();
        return (new View())->render('decanat.groups', ['groups' => $groups]);
    }

    // Добавление группы
    public function add_group(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required', 'unique:groups,name']
            ], [
                'required' => 'Поле :field пусто',
                'unique' => 'Поле :field должно быть уникально'
            ]);

            if ($validator->fails()) {
                return new View('decanat.add_group', [
                    'message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
                ]);
            }

            if (Group::create($request->all())) {
                app()->route->redirect('/decanat/groups');
            }
        }
        
        return new View('decanat.add_group');
    }

    // ========== ДИСЦИПЛИНЫ ==========
    
    // Список дисциплин
    public function disciplines(): string
    {
        $disciplines = Discipline::all();
        return (new View())->render('decanat.disciplines', ['disciplines' => $disciplines]);
    }

    // Добавление дисциплины
    public function add_discipline(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required', 'unique:disciplines,name']
            ], [
                'required' => 'Поле :field пусто',
                'unique' => 'Поле :field должно быть уникально'
            ]);

            if ($validator->fails()) {
                return new View('decanat.add_discipline', [
                    'message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
                ]);
            }

            if (Discipline::create($request->all())) {
                app()->route->redirect('/decanat/disciplines');
            }
        }
        
        return new View('decanat.add_discipline');
    }

    // ========== ПРИКРЕПЛЕНИЕ ДИСЦИПЛИН К ГРУППАМ ==========
    
    // Прикрепление дисциплины к группе
    public function attach_discipline(Request $request): string
    {
        $groups = Group::all();
        $disciplines = Discipline::all();
        
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'group_id' => ['required', 'number'],
                'discipline_id' => ['required', 'number'],
                'course' => ['number'],
                'semester' => ['number']
            ], [
                'required' => 'Поле :field пусто',
                'number' => 'Поле :field должно быть числом'
            ]);

            if ($validator->fails()) {
                return new View('decanat.attach_discipline', [
                    'groups' => $groups,
                    'disciplines' => $disciplines,
                    'message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
                ]);
            }

            if (GroupDiscipline::create($request->all())) {
                app()->route->redirect('/decanat/groups');
            }
        }
        
        return new View('decanat.attach_discipline', [
            'groups' => $groups,
            'disciplines' => $disciplines
        ]);
    }

    // ========== УСПЕВАЕМОСТЬ ==========
    
    // Фиксация успеваемости студента
    public function add_performance(Request $request): string
    {
        $students = Student::all();
        $disciplines = Discipline::all();
        
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'student_id' => ['required', 'number'],
                'discipline_id' => ['required', 'number'],
                'hours' => ['number'],
                'control_type' => ['required']
            ], [
                'required' => 'Поле :field пусто',
                'number' => 'Поле :field должно быть числом'
            ]);

            if ($validator->fails()) {
                return new View('decanat.add_performance', [
                    'students' => $students,
                    'disciplines' => $disciplines,
                    'message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
                ]);
            }

            if (StudentPerformance::create($request->all())) {
                app()->route->redirect('/decanat/performance');
            }
        }
        
        return new View('decanat.add_performance', [
            'students' => $students,
            'disciplines' => $disciplines
        ]);
    }

    // Просмотр успеваемости
    public function performance(): string
    {
        $performance = StudentPerformance::with(['student', 'discipline'])->get();
        return (new View())->render('decanat.performance', ['performance' => $performance]);
    }

    // Успеваемость студента по дисциплинам
    public function student_performance(Request $request): string
    {
        $students = Student::all();
        $studentId = $request->get('student_id') ?? null;
        $performance = null;
        
        if ($studentId) {
            $performance = StudentPerformance::where('student_id', $studentId)
                ->with(['student', 'discipline'])
                ->get();
        }
        
        return (new View())->render('decanat.student_performance', [
            'students' => $students,
            'performance' => $performance,
            'selectedStudentId' => $studentId
        ]);
    }

    // Успеваемость студентов по группам и дисциплинам
    public function group_performance(Request $request): string
    {
        $groups = Group::all();
        $disciplines = Discipline::all();
        $groupId = $request->get('group_id') ?? null;
        $disciplineId = $request->get('discipline_id') ?? null;
        $performance = null;
        
        if ($groupId && $disciplineId) {
            $performance = StudentPerformance::where('discipline_id', $disciplineId)
                ->whereHas('student', function($query) use ($groupId) {
                    $query->where('group_id', $groupId);
                })
                ->with(['student', 'discipline'])
                ->get();
        }
        
        return (new View())->render('decanat.group_performance', [
            'groups' => $groups,
            'disciplines' => $disciplines,
            'performance' => $performance,
            'selectedGroupId' => $groupId,
            'selectedDisciplineId' => $disciplineId
        ]);
    }

    // Дисциплины группы по курсу/семестру
    public function group_disciplines(Request $request): string
    {
        $groups = Group::all();
        $groupId = $request->get('group_id') ?? null;
        $course = $request->get('course') ?? null;
        $semester = $request->get('semester') ?? null;
        $disciplines = null;
        
        if ($groupId) {
            $query = GroupDiscipline::where('group_id', $groupId)
                ->with(['discipline', 'group']);
            
            if ($course) {
                $query->where('course', $course);
            }
            
            if ($semester) {
                $query->where('semester', $semester);
            }
            
            $disciplines = $query->get();
        }
        
        return (new View())->render('decanat.group_disciplines', [
            'groups' => $groups,
            'disciplines' => $disciplines,
            'selectedGroupId' => $groupId,
            'selectedCourse' => $course,
            'selectedSemester' => $semester
        ]);
    }
}

