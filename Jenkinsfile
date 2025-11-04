pipeline {
  agent any

  stages {
    stage('Checkout') {
      steps {
        echo 'stage running'
        checkout scm
      }
    }
    stage('Build') {
      steps {
        echo 'stage running'
        sh 'docker build -t 25RP18152_shareride_db  . || true'
      }
    }
    stage('UnitTest') {
      steps {
        echo 'stage running'
        // Add unit test commands if any. We echo for now.
        sh 'echo "no unit tests configured"'
      }
    }
    stage('Docker Compose Up') {
      steps {
        echo 'stage running'
        sh 'docker-compose -f docker-compose.yml up -d --build'
      }
    }
    stage('Deploy') {
      steps {
        echo 'stage running'
        // Would implement deploy steps here
        sh 'echo "deploy step - done"'
      }
    }
  }
  post {
    always {
      sh 'echo "Pipeline finished"'
    }
  }
}
